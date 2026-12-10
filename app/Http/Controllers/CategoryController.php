<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  public function Index()
  {
    $category=Category::with('Products')->get();
    return response()->json($category);

  }
  
  public function store(Request $request)
  {
    $category =Category::create
    ([
    'description'=>$request->description
    ]);
      return response()->json($category);
   
  }


  
    public function update(Request $request,$id)
  {
    $category=Category::findOrFail($id);
    if($request-> has('description')){
      $category->description=$request->description;
    }
    $category->save();
    return response()->json(["aslkfja",$category]);
  }


  
    public function destoy($id)
  {
    $category=Category::findOrFail($id);
    $category->delete();
    return response()->json(["aslkfja"]);
  }
  
    //
}
