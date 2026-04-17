<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
Use App\Models\Product;

class StoreController extends Controller
{
    //
    public function show(){
        
        return view('store', [
            // 'products' => Product::with(['product_category'])->get()]);
            'products' => Product::where('stock', '>', 0)->with(['product_category'])->get()
            ]);
    }
    public function product_insert_form(){
        return view('product.insert-form', [
            'product_categories' => ProductCategory::all()
        ]);
    }
}
