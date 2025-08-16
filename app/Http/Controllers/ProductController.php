<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

use Illuminate\Support\Facades\Validator;

class ProductController extends Controller

{

    public function index(){
        $products=Product::all();

        return response()->json([
            'products'=>$products,
        ],200);
    }
    
    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'description'=>'required|string',
            'price'=>'required|numeric',
            'image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if($validator->fails()){
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $imagePath=$request->file('image')->store('public/products');

        $product=Product::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'image'=>basename($imagePath),
        ]);

       
        return response()->json([
            'message' => 'Product created successfully!',
            'product' => $product,
        ], 201);
    }
}
