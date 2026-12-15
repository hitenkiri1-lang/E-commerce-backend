<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductList;

class ProductListController extends Controller
{
    public function ProductListByRemark(Request $request)
    {
        $remark = $request->remark;
        $productList = ProductList::where('remark',$remark)->limit(8)->get();
        return $productList;
    }

    public function ProductListByCategory(Request $request) 
    {
        $Category = $request->category;
        $productList = ProductList::where('category',$Category)->get();
        return $productList;

    }

    public function ProductListBySubCategory(Request $request)
    {
        $Category = $request->category;
        $SubCategory = $request->subcategory;
        $productList = ProductList::where('category',$Category)->where('subcategory',$SubCategory)->get();
        return $productList;
    }

    public function ProductBySearch(Request $request)
    {
        $key = $request->key;
        $productList = ProductList::where('title','LIKE',"%{$key}%")->orwhere('brand','LIKE',"%{$key}%")->get();
        return $productList;
    }

    public function SimilarProduct(Request $request)
    {
        $subcategory = $request->subcategory;
        $productlist = ProductList::where('subcategory',$subcategory)->orderBy('id','desc')->limit(6)->get();
        return $productlist;
    }

/////////////////////////////// Product List methods backend ////////////////////////////
    public function GetAllProduct()
    {
        $products = ProductList::latest()->get();
        return view('backend.product.product_all',compact('products'));
    }
}
