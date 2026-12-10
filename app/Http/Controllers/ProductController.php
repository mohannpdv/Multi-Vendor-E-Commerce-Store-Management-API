<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function Index()
  {
    $c=Product::with(["Shopes","category"])->get();
    return response()->json($c);
    
    
    //
    
  }
  


  public function Show($id)
  {
    
    $product=Product::with(["shopes","category"])->findOrFail($id);
    return response()->json(["بيانات المنتج",$product]);

  }
  
  public function ShowNmae($name)
  {
    
    $product=Product::with(["shopes","category"])->where('name',$name)->first();
    return response()->json(["بيانات المنتج",$product]);

  }

public function ShowName1($price)
  {
    
    $product=Product::with(["shopes","category"])->where('price',">",$price)->get();
    return response()->json(["بيانات المنتج",$price]);

  }
   public function store(Request $request){
    $order=Order::create([
      'name'=>$request->name,
      'price'=>$request->price,
      'statuse'=>$request->statuse,
      'photo'=>$request->photo,
      'category_id'=>$request->category_id
    ]);

 
$v = $request->validate([
    "name"        => "required|max:50",
    "price"       => "required|numeric",
    "category_id" => "required|exists:categories,id",
]);}
public function update(Request $request,$id){
  $product=Product::findorfail($id);
  if($request->has('name')){
    $product->name =$request->name;
  }
  if($request->has('price')){
    $product->price =$request->price;
  }
  if($request->has('statuse')){
    $product->statuse =$request->statuse;
  }
  if($request->has('photo')){
    $product->photo =$request->photo;
  }
  if($request->has('category_id')){
    $product->category_id =$request->category_id;
  }
  $product->save();
  return response()->json(["fasfaf",$product]);
}

}