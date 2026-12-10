<?php

namespace App\Http\Controllers;

use App\Models\stackholder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('citys',[CityController::class,"Index"]);
Route::post('citys',[CityController::class,"store"]);
Route::put('citys/{id}',[CityController::class,'update']);


Route::get('categorys',[CategoryController::class,"index"]);
Route::post('ctegorys',[CategoryController::class,"store"]);
Route::put('categorys/{id}',[CategoryController::class,"update"]);
Route::delete('categorys/{id}',[CategoryController::class,"destoy"]);


Route::get('shops',[ShopeController::class,"Index"])->middleware('auth:sanctum');
Route::post('shops',[ShopeController::class,"store"])->middleware(['auth:sanctum','admin']);

Route::post('addProduct/{id}',[ShopeController::class,"addProduct"]);




Route::get('products',[ProductController::class,"Index"]);
Route::post('products',[ProductController::class,"store"]);
Route::put('products/{id}',[ProductController::class,"update"]);
Route::get('Products/{id}',[ProductController::class,"Show"]);
Route::get('shopstack/{id}',[ProductShopeController::class,"shopstack"]);
Route::get('shopstack10/{id}',[ProductShopeController::class,"shopstack10"]);
Route::get('productnoshop',[ProductShopeController::class,"productnoshop"]);
//Route::get('/shops/{shopId}/stock-report', [ProductShopeController::class, 'shopStockReport']);
//GET /api/shops/3/stock-report?fromDate=2026-10-01
Route::get('/shops/{shopId}/shopStockReports',[ProductShopeController::class,"shopStockReports"]);
Route::get('/shops/{shopId}/shopStockReportYear',[ProductShopeController::class,"shopStockReportYear"]);
Route::get('/shop/{shopid}/products-by-price', [ProductShopeController::class, 'shopProductsByPriceRange']);

Route::get('showProduct/{id}',[ProductShopeController::class,"showProduct"]);

Route::get('shopsQuantityRange/{id}', [ProductShopeController::class, 'shopsQuantityRange']);




Route::put('orders/{id}', [OrderController::class, 'update']);
Route::delete('orders/{id}', [OrderController::class, 'destroy']);
//report

// 1.  إنشاء طلب جديد وخصم المخزون (US08)
Route::post('/orders/store', [OrderController::class, 'store']);

// 2.  التحقق من توفر المنتجات في المخزون قبل إنشاء الطلب (US09)
Route::post('/orders/check-stock', [OrderController::class, 'checkStock']);

// 3.  عرض تفاصيل طلب محدد للمدير والمراجعة (US11)
Route::get('/orders/{id}/details', [OrderController::class, 'showOrderDetails']);

Route::middleware('order.time')->group(function()
{


});


Route::middleware('shop.open')->group(function()
{


Route::get('toggles/{id}',[ShopeController::class,"toggle"]);
});
    
Route::post('Orders',[OrderController::class,"store"]);


Route::post('login-User', [UserController::class, 'login']);


Route::post('userStor', [UserController::class, 'store']);


Route::get('price/{p}',[ProductController::class,"ShowName1"]); 


Route::get('order', [OrderController::class, 'index']);


Route::post('order', [OrderController::class, 'store']);


Route::delete('order/{id}', [OrderController::class, 'destroy']);


Route::post('store', [UserController::class, 'store']);


Route::post('sttt',[OrderController::class,"store"]);


Route::post('createOrder',[UserController::class,"createOrder"])->middleware('auth:sanctum');


Route::post('store_admin',[AdminController::class,"store"]);

Route::post('login_admin',[AdminController::class,"login"]);



Route::post('store_store_Stackholder
',[StackholderController::class,"store"]);