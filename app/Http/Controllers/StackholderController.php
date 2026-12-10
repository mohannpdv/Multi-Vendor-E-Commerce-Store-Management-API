<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequest;
use App\Models\stackholder;
use Illuminate\Support\Facades\Hash;

class StackholderController extends Controller
{
    public function store(StoreRequest $request)
    {
        $v = $request->validated();
        $v['password'] = Hash::make($request->password);

        $Stackholder = stackholder::create($v);
        $token = $Stackholder->createToken('admin')->plainTextToken;

        return response()->json([
            'message' => 'تم انشاء حساب',
            'token' => $token,
            'data' => $Stackholder,
        ], 201);
    }
}
    //

