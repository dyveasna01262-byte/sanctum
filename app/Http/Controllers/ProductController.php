<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function product(){
        $product=Product::with('user')->get;
        return responee($product,200,'get success');
    }
    public function insert(Request $req){
        $product=$req->validate([
            'product_name'=>'required',
            'price'=>'required',
            'description'=>'required',
        ]);
        $product['status']=$req->status;
        $product['user_id']=$req->user_id;
        Product::create($product);
        return responee($product,200,'Insert success');
    }
    public function getproduct($id){
        $product=Product::findOrFail($id);
        return responee($product,200,"Get success");
    }
    public function edit(Request $req ,$id){
        $data=$req->validate([
            'product_name'=>'required',
            'price'=>'required',
            'description'=>'required',
        ]);
        $product=Product::findOrfail($id);
        $product->update($data);
        return responee($data,200,"Update success");
    }
    public function delete($id){
        $product=Product::findOrfail($id);
        $product->delete($product);
        return responee($product,200,"delete success");
    }
}
