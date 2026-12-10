<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
      public function Index()
  {
    $city=City::with('shope')->get();
    return response()->json($city);

  }
  
  public function store(Request $request)
  {
    $city =City::create
    ([
    'name'=>$request->name
    ]);
      return response()->json($city);
   
  }
  public function update(Request $request ,$id)
  {
    $city=City::findorfail($id);
    if($request->has('name')){
      $city->name=$request->name;
    }
    $city->save();
    return response()->json(["gfwsljg",$city]);

  }
    //
}
