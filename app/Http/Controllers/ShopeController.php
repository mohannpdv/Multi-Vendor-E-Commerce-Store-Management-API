<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Shope;
use Illuminate\Http\Request;

class ShopeController extends Controller
{
      public function Index()
  {
    $shope=Shope::with('City','Products')->get();
    return response()->json($shope);

  }
  
    public function addProduct(Request $request ,$id)
  {
    $shop=Shope::find($id);
    if(!$shop){
        return response()->json(["message"=>"shop not found"]);
    
}
foreach($request->Products as $Product){
    $Product1=Product::find($Product['id']);
    if (!$Product1)
        return response()->json(["message"=>"product not found"]);  
/*    
$shop->Products()->attach
($Product['id'],['quantity'=>$Product['quantity']]);
*/

$shop->Products()->syncWithoutDetaching
([$Product['id']=>['quantity'=>$Product['quantity']]]);

    }
    
        return response()->json(["message"=>"product added to shop "]);



}
   public function store(Request $request)
  {
      $shope = Shope::create([
           'name' => $request->name,  
           'address' => $request->address,
           'time' => $request->time,
           'phone' => $request->phone,
           'photo' => $request->photo,
           'city_id' => $request->city_id,
       ]);
  }

    public function toggle($shopid){
        $shop=Shope::find($shopid);
    if(!$shop){
        return response()->json(["message"=>"shop not found"]);
    }
    $shop->isOpen = ($shop->isOpen == 0) ? 1 : 0 ;
    $shop->save();
    return response()->json(
        [
            'message'=>'shop haschanged'
        ]
    );
    
    //
    
}}