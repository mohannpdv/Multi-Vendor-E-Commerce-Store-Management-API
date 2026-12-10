<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequest;
use App\Models\Order;
use App\Models\Shope;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
public function store(StoreRequest $request){    
    $v= array_merge($request->validated(),
     $request->validate([
        "age"=>"nullable|numeric",
        "photo"=>"nullable|image|accepted_formats:jpg,jpeg,gif,svg,|max:2048"
              ])
    );
      $v['password']=Hash::make($request->password);
      $user=User::create($v);
      $token=$user->createToken('DokanUser')->plainTextToken;
      return response()->json([
        "token"=>$token,

        "message"=>"تم انشاء المستخدم"
      ]);
      }

  public function login(Request $request){
$v= $request->validate([
        
        "password"=>"required|min:6",
        "email"=>"required|email|exists:users,email"]
      );    
      $user=User::where('email',$v['email'])->first();
      if(!$user)
        {
          return response()->json([
            "message"=>"هذا الايميل خطأ",
            
          ]);
        }
        if(!Hash::check($request->password,$user->password)){
          return response()->json([
            "message"=>"خطأفي كمة المرور"
          ]);
        }
    $token=$user->createToken('Dokan-User')->plainTextToken;
    return response()->json([
      "message"=>"تم تسجيل الدخول ",
      "user"=>$user,
      "token"=>$token
    ]);
    

  }

  public function createOrder(Request $request){
 
    $orderUser = Order::create([
        'user_id' => $request->user_id,
        'shop_id' => $request->shop_id,
        'stat'    => $request->stat,
        'price'   => $request->price,
        'date'    => $request->date,
        'time'    => $request->time,
    ]);

    $Data = [$orderUser];
    $shop = Shope::find($request->shop_id);

    foreach ($request->products as $product) {
        $productId = $product['product_id'];
        $quantity = $product['quantity'];

        $currentStock = $shop->products()->where('product_id', $productId)->first();

        
        if (!$currentStock || $currentStock->pivot->qunity < $quantity) {
            return response()->json([
                'message' => 'الكمية غير متوفرة للمنتج' . $productId
            ], 400);
        }

        $shop->products()->updatePivot($productId, [
            'quanity' => max($currentStock->pivot->qunity - $quantity)
        ]);
    }

    $orderUser->Product()->syncWithoutDetaching($Data);

    return response()->json([
        'message'   => 'order created successfully',
        'new order' => $orderUser
    ]);

    
  }

    //
}
