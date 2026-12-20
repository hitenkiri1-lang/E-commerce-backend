<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductCart;
use App\Models\ProductList;
use App\Models\CartOrder;

class ProductCartController extends Controller
{
    public function AddToCart(Request $request)
    {
        $email = $request->user()->email;
        $size = $request->input('size');
        $color = $request->input('color');
        $quantity = $request->input('quantity');
        $product_code = $request->input('product_code');

        $productDetails = ProductList::where('product_code', $product_code)->get();
        $price = $productDetails[0]['price'];
        $special_price = $productDetails[0]['special_price'];

        if ($special_price == "na") {
            $total_price = $price * $quantity;
            $unit_price = $price;
        } else {
            $total_price = $special_price * $quantity;
            $unit_price = $special_price;
        }

        $result = ProductCart::insert([
            'email' => $email,
            'image' => $productDetails[0]['image'],
            'product_name' => $productDetails[0]['title'],
            'product_code' => $productDetails[0]['product_code'],
            'size' => "Size: " . $size,
            'color' => "Color:" . $color,
            'quantity' => $quantity,
            'unit_price' => $unit_price,
            'total_price' => $total_price,

        ]);

        return $result;
    }

    public function CartCount(Request $request)
    {
        $product_code = $request->product_code;
        $result = ProductCart::count();
        return $result;
    }

    public function CartList(Request $request)
    {
        $email = $request->email;
        $result = ProductCart::where('email', $email)->get();
        return $result;
    }

    public function RemoveCartList(Request $request)
    {
        $id = $request->id;
        $result = ProductCart::where('id', $id)->delete();
        return $result;
    }

    // public function CartItemPlus(Request $request)
    // {
    //     $id = $request->id;
    //     $quantity = $request->quantity;
    //     $price = $request->price;

    //     $newQuantity = $quantity + 1;
    //     $total_price = $newQuantity * $price;

    //     $result = ProductCart::where('id', $id)->update([
    //         'quantity' => $newQuantity,
    //         'total_price' => $total_price
    //     ]);

    //     return $result;
    // }

    // public function CartItemMinus(Request $request)
    // {
    //     $id = $request->id;
    //     $quantity = $request->quantity;
    //     $price = $request->price;

    //     $newQuantity = $quantity - 1;
    //     $total_price = $newQuantity * $price;

    //     $result = ProductCart::where('id', $id)->update([
    //         'quantity' => $newQuantity,
    //         'total_price' => $total_price
    //     ]);

    //     return $result;
    // }

    public function CartItemPlus(Request $request)
{
    $item = ProductCart::find($request->id);

    if (!$item) {
        return 0;
    }

    $item->quantity = $item->quantity + 1;
    $item->total_price = $item->quantity * $item->unit_price;
    $item->save();

    return $item;
}

public function CartItemMinus(Request $request)
{
    $item = ProductCart::find($request->id);

    if (!$item || $item->quantity <= 1) {
        return 0;
    }

    $item->quantity = $item->quantity - 1;
    $item->total_price = $item->quantity * $item->unit_price;
    $item->save();

    return $item;
}

    public function CartOrder(Request $request)
    {
        $city = $request->input('city');
        $paymentMethod = $request->input('payment_method');
        $yourName = $request->input('name');
        $email = $request->input('email');
        $DeliveryAddress = $request->input('delivery_address');
        $invoice_no = $request->input('invoice_no');
        $DeliveryCharge = $request->input('delivery_charge');

        date_default_timezone_set('Asia/Kolkata');
        $request_time = date('h:i:s A');
        $request_date = date('d-m-Y');

        $CartList = ProductCart::where('email', $email)->get();

        foreach ($CartList as $CartListitem) {
            $CartInsertDeleteResult = "";

            $resultInsert = CartOrder::insert([
                'invoice_no' => "Easy" . $invoice_no,
                'product_name' => $CartListitem['product_name'],
                'product_code' => $CartListitem['product_code'],
                'size' => $CartListitem['size'],
                'color' => $CartListitem['color'],
                'quantity' => $CartListitem['quantity'],
                'unit_price' => $CartListitem['unit_price'],
                'total_price' => $CartListitem['total_price'],
                'email' => $CartListitem['email'],
                'name' => $yourName,
                'payment_method' => $paymentMethod,
                'delivery_address' => $DeliveryAddress,
                'city' => $city,
                'delivery_charge' => $DeliveryCharge,
                'order_date' => $request_date,
                'order_time' => $request_time,
                'order_status' => "Pending",

            ]);

            if ($resultInsert == 1) {
                $resultDelete = ProductCart::where('id', $CartListitem['id'])->delete();
                if ($resultDelete == 1) {
                    $CartInsertDeleteResult = 1;
                } else {
                    $CartInsertDeleteResult = 0;
                }
            }

        }
        return $CartInsertDeleteResult;
    }

    public function OrderListByUser(Request $request)
    {
        $email = $request->user()->email;
        $result = CartOrder::where('email', $email)->orderBy('id', 'DESC')->get();
        return $result;
    }

/////////////////////////////////// Order Process from backend //////////////////////////////////////
    public function PendingOrder()
    {
        $orders = CartOrder::where('order_status','Pending')->orderBy('id','DESC')->get();
        return view('backend.orders.pending_orders',compact('orders'));
    }

    public function ProcessingOrder()
    {
        $orders = CartOrder::where('order_status','Processing')->orderBy('id','DESC')->get();
        return view('backend.orders.processing_orders',compact('orders'));
    }

    public function CompleteOrder()
    {
        $orders = CartOrder::where('order_status','Complete')->orderBy('id','DESC')->get();
        return view('backend.orders.complete_orders',compact('orders'));
    }

    public function OrderDetails($id)
    {
        $order = CartOrder::findOrFail($id);
        return view('backend.orders.order_details',compact('order'));
    }

    public function PendingToProcessing($id)
    {
        CartOrder::findOrFail($id)->update([
            'order_status' => 'Processing',
        ]);

        $notification = array(
                'message' => 'Order Processing Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('pending.order')->with($notification);
    }

    public function ProcessingToComplete($id)
    {
        CartOrder::findOrFail($id)->update([
            'order_status' => 'Complete',
        ]);

        $notification = array(
                'message' => 'Order Complete Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('processing.order')->with($notification);
    }
}
