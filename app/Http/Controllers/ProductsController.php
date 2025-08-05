<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index(){
        $products = Products::all();
        return view('index',['products'=>$products]);
    }
    public function create(){
        return view('create');
    }

    public function store(Request $request){
        $data=$request->validate([
            "name"=>"required",
            "price"=>"required",
            "quantity"=>"required",
            "description"=>"nullable"
        ]);

        $storeProducts = Products::create($data);

        return redirect(route('index'));
    }

    public function edit(Products $product) {
        return view("edit",['product'=>$product]);
    }

    public function update(Request $request, Products $product){
        $data=$request->validate([
            "name"=>"required",
            "price"=>"required",
            "quantity"=>"required",
            "description"=>"nullable"
        ]);

        $product->update($data);
        return redirect(route('index'));
    }

    public function deletekor(Products $product){
        $product->delete();
        return redirect(route('index'));
    }
}
