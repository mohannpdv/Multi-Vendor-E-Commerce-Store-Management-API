<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequest;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;
use Laravel\Sanctum\HasApiTokens;

class AdminController extends Controller
{
    use HasFactory,HasApiTokens;
   
    public function store(StoreRequest $request){
          $v= $request->validated();

          $v['pasword']=Hash::make($request->password);
    $admin=Admin::create($v);
    $token=$admin->createToken('admin')->plainTextToken;
    return response()->json(['تم انشاء حساب']);

    }
    public function login(StoreRequest $request){
          $v= $request->validated();
              $admin=Admin::where('email',$v['email'])->first();
      if(!$admin)
        {
          return response()->json([
            "message"=>"هذا الايميل خطأ",
            
          ]);
        }
        if(!Hash::check($request->password,$admin->password)){
          return response()->json([
            "message"=>"خطأفي كمة المرور"
          ]);
        }
    $token=$admin->createToken('admin-token')->plainTextToken;
    return response()->json([
      "message"=>"تم تسجيل الدخول ",
      "admin"=>$admin,
      "token"=>$token
    ]);
    
        
    }
    public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        "message" => "Logout successful"
    ]);
}
public function me(Request $request)
{
    return response()->json($request->user());
}



public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:admins',
        'password' => 'required|string|min:8',
    ]);

    $admin = Admin::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return response()->json([
        'message' => 'Admin registered successfully',
        'admin' => $admin,
    ], 201);
}
    
    //
}
