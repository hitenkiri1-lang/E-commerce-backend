<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductList;
use App\Models\ProductDetails;
use App\Models\Category;
use App\Models\Subcategory;
use Intervention\Image\Laravel\Facades\Image;


class ProductListController extends Controller
{
    public function ProductListByRemark(Request $request)
    {
        $remark = $request->remark;
        $productList = ProductList::where('remark', $remark)->limit(12)->get();
        return $productList;
    }

    public function ProductListByCategory(Request $request)
    {
        $Category = $request->category;
        $productList = ProductList::where('category', $Category)->get();
        return $productList;

    }

    public function ProductListBySubCategory(Request $request)
    {
        $Category = $request->category;
        $SubCategory = $request->subcategory;
        $productList = ProductList::where('category', $Category)->where('subcategory', $SubCategory)->get();
        return $productList;
    }

    public function ProductBySearch(Request $request)
    {
        $key = $request->key;
        $productList = ProductList::where('title', 'LIKE', "%{$key}%")->orwhere('brand', 'LIKE', "%{$key}%")->get();
        return $productList;
    }

    public function SimilarProduct(Request $request)
    {
        $subcategory = $request->subcategory;
        $productlist = ProductList::where('subcategory', $subcategory)->orderBy('id', 'desc')->limit(6)->get();
        return $productlist;
    }

    /////////////////////////////// Product List methods backend ////////////////////////////
    public function GetAllProduct()
    {
        $products = ProductList::latest()->paginate(10);
        return view('backend.product.product_all', compact('products'));
    }

    public function AddProduct()
    {
        $category = Category::orderBy('category_name', 'ASC')->get();
        $subcategory = Subcategory::orderBy('subcategory_name', 'ASC')->get();
        return view('backend.product.product_add', compact('category', 'subcategory'));
    }

    public function StoreProduct(Request $request)
    {
        $request->validate([
            'product_code' => 'required',
        ], [
            'product_code.required' => 'Input Product Code'
        ]);

        $image = $request->file('image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalName();
        Image::read($image)->resize(711, 960)->save(public_path('upload/product/' . $name_gen));
        $save_url = 'http://127.0.0.1:8000/upload/product/' . $name_gen;

        $product_id = ProductList::insertGetId(
            [
                'title' => $request->title,
                'price' => $request->price,
                'special_price' => $request->special_price,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'remark' => $request->remark,
                'brand' => $request->brand,
                'product_code' => $request->product_code,
                'image' => $save_url,
            ]
        );

        //////// Insert into product details table ///////////

        $image1 = $request->file('image_one');
        $name_gen1 = hexdec(uniqid()) . '.' . $image1->getClientOriginalName();
        Image::read($image1)->resize(711, 960)->save(public_path('upload/productdetails/' . $name_gen1));
        $save_url1 = 'http://127.0.0.1:8000/upload/productdetails/' . $name_gen1;

        $image2 = $request->file('image_two');
        $name_gen2 = hexdec(uniqid()) . '.' . $image2->getClientOriginalName();
        Image::read($image2)->resize(711, 960)->save(public_path('upload/productdetails/' . $name_gen2));
        $save_url2 = 'http://127.0.0.1:8000/upload/productdetails/' . $name_gen2;

        $image3 = $request->file('image_three');
        $name_gen3 = hexdec(uniqid()) . '.' . $image3->getClientOriginalName();
        Image::read($image3)->resize(711, 960)->save(public_path('upload/productdetails/' . $name_gen3));
        $save_url3 = 'http://127.0.0.1:8000/upload/productdetails/' . $name_gen3;

        $image4 = $request->file('image_four');
        $name_gen4 = hexdec(uniqid()) . '.' . $image4->getClientOriginalName();
        Image::read($image4)->resize(711, 960)->save(public_path('upload/productdetails/' . $name_gen4));
        $save_url4 = 'http://127.0.0.1:8000/upload/productdetails/' . $name_gen4;

        ProductDetails::insert([
            'product_id' => $product_id,
            'image_one' => $save_url1,
            'image_two' => $save_url2,
            'image_three' => $save_url3,
            'image_four' => $save_url4,
            'short_description' => $request->short_description,
            'color' => $request->color,
            'size' => $request->size,
            'long_description' => $request->long_description,
        ]);

        $notification = array(
            'message' => 'Product Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.product')->with($notification);

    }

    public function EditProduct($id)
    {
        $category = Category::orderBy('category_name', 'ASC')->get();
        $subcategory = Subcategory::orderBy('subcategory_name', 'ASC')->get();
        $product = ProductList::findOrFail($id);
        $details = ProductDetails::where('product_id', $id)->get();
        return view('backend.product.product_edit', compact('category', 'subcategory', 'product', 'details'));
    }

    public function UpdateProduct(Request $request)
    {
        $request->validate([
            'product_code' => 'required',
        ], [
            'product_code.required' => 'Input Product Code'
        ]);

        $product_id = $request->id;

        $product = ProductList::findOrFail($product_id);
        $details = ProductDetails::where('product_id', $product_id)->firstOrFail();

        $save_url = $product->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalName();
            Image::read($image)->resize(711, 960)->save(public_path('upload/product/' . $name_gen));
            $save_url = 'http://127.0.0.1:8000/upload/product/' . $name_gen;
        }

        ProductList::where('id', $product_id)->update([
            'title' => $request->title,
            'price' => $request->price,
            'special_price' => $request->special_price,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'remark' => $request->remark,
            'brand' => $request->brand,
            'product_code' => $request->product_code,
            'image' => $save_url,
        ]);

        //////// Update product details table ///////////

        $save_url1 = $details->image_one;
        if ($request->hasFile('image_one')) {
            $image1 = $request->file('image_one');
            $name_gen1 = hexdec(uniqid()) . '.' . $image1->getClientOriginalName();
            Image::read($image1)->resize(711, 960)->save(public_path('upload/productdetails/' . $name_gen1));
            $save_url1 = 'http://127.0.0.1:8000/upload/productdetails/' . $name_gen1;
        }

        $save_url2 = $details->image_two;
        if ($request->hasFile('image_two')) {
            $image2 = $request->file('image_two');
            $name_gen2 = hexdec(uniqid()) . '.' . $image2->getClientOriginalName();
            Image::read($image2)->resize(711, 960)->save(public_path('upload/productdetails/' . $name_gen2));
            $save_url2 = 'http://127.0.0.1:8000/upload/productdetails/' . $name_gen2;
        }

        $save_url3 = $details->image_three;
        if ($request->hasFile('image_three')) {
            $image3 = $request->file('image_three');
            $name_gen3 = hexdec(uniqid()) . '.' . $image3->getClientOriginalName();
            Image::read($image3)->resize(711, 960)->save(public_path('upload/productdetails/' . $name_gen3));
            $save_url3 = 'http://127.0.0.1:8000/upload/productdetails/' . $name_gen3;
        }

        $save_url4 = $details->image_four;
        if ($request->hasFile('image_four')) {
            $image4 = $request->file('image_four');
            $name_gen4 = hexdec(uniqid()) . '.' . $image4->getClientOriginalName();
            Image::read($image4)->resize(711, 960)->save(public_path('upload/productdetails/' . $name_gen4));
            $save_url4 = 'http://127.0.0.1:8000/upload/productdetails/' . $name_gen4;
        }

        ProductDetails::where('product_id', $product_id)->update([
            'image_one' => $save_url1,
            'image_two' => $save_url2,
            'image_three' => $save_url3,
            'image_four' => $save_url4,
            'short_description' => $request->short_description,
            'color' => $request->color,
            'size' => $request->size,
            'long_description' => $request->long_description,
        ]);

        $notification = array(
            'message' => 'Product Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.product')->with($notification);
    }

    public function DeleteProduct($id)
    {
        $product = ProductList::findOrFail($id);
        $details = ProductDetails::where('product_id', $id)->first();

        // helper: turn the saved URL back into a file path and delete the file
        $deleteFile = function ($url) {
            if ($url) {
                $path = public_path(str_replace('http://127.0.0.1:8000/', '', $url));
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
        };

        $deleteFile($product->image);

        if ($details) {
            $deleteFile($details->image_one);
            $deleteFile($details->image_two);
            $deleteFile($details->image_three);
            $deleteFile($details->image_four);
            ProductDetails::where('product_id', $id)->delete();
        }

        ProductList::where('id', $id)->delete();

        $notification = array(
            'message' => 'Product Deleted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
}
