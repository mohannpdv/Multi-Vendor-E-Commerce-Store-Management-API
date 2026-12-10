<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shope;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with("Product","Shope","User");
        return response()->json($orders);
    }
public function store(Request $request)
{  $order = Order::create([
        'name'    => $request->name,   
        'price'   => $request->price,
        'user_id' => $request->user_id,
    ]);

    foreach($request->products as $product){
        $order->Product()->attach($product['product_shop_id'], ['quantity' => $product['quantity']]);
    }

    return response()->json([
        'message'   => 'order created successfully',
        'new order' => $order
    ]);
}
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        if ($request->has('name')) {
            $order->name = $request->name;
        }
        if ($request->has('price')) {
            $order->price = $request->price;
        }
        $order->save();
        return response()->json($order);
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete(); 
         return response()->json(['message' => 'deleted']);
    }
//جلب جميع طلبات المستحدم 
public function customerOrders($userId)
{
    $user = User::find($userId);

    if (!$user) {
        return response()->json([
            'message' => 'Customer not found'
        ], 404);
    }

    $orders = Order::where('user_id', $userId)
        ->with(['products','shop'])
        ->orderBy('date', 'desc')
        ->get()
        ->map(function ($order) {
            return [
                'order_id' => $order->id,
                'status' => $order->stat,
                'price' => $order->price,
                'date' => $order->date,
                'time' => $order->time,
                'shop' => $order->shop ? [
                    'shop_id' => $order->shop->id,
                    'shop_name' => $order->shop->name
                ] : null,
                'products' => $order->products->map(function ($product) {
                    return [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $product->pivot->quntity ?? null
                    ];
                })
            ];
        });

    return response()->json([
        'customer_id' => $user->id,
        'customer_name' => $user->name,
        'orders_count' => $orders->count(),
        'orders' => $orders
    ]);
}

//User 8
public function storeProduct(Request $request)
{
    // 1. إنشاء الطلب الأساسي
    $order = Order::create([
        'user_id' => $request->user_id,
        'shop_id' => $request->shop_id,
        'stat'    => $request->stat,
        'price'   => $request->price,
        'date'    => $request->date,
        'time'    => $request->time,
    ]);

    $syncData = [];
    $shop = Shope::find($request->shop_id);

    // 2. حلقة سريعة للتحقق، تجهيز البيانات، وخصم المخزون
    foreach ($request->products as $product) {
        $productId = $product['product_id'];
        $qty = $product['quantity'];

        $currentStock = $shop->products()->where('product_id', $productId)->first();

        // فحص الكمية
        if (!$currentStock || $currentStock->pivot->qunity < $qty) {
            return response()->json([
                'message' => 'الكمية غير متوفرة للمنتج ذو المعرف: ' . $productId
            ], 400);
        }

        // تجهيز بيانات الـ Pivot
        $syncData[$productId] = ['qunity' => $qty];

        // خصم المخزون من المحل
        $shop->products()->updateExistingPivot($productId, [
            'qunity' => max(0, $currentStock->pivot->qunity - $qty)
        ]);
    }

    // 3. ربط المنتجات بالطلب دفعة واحدة
    $order->Product()->syncWithoutDetaching($syncData);

    return response()->json([
        'message'   => 'order created successfully',
        'new order' => $order
    ]);
}


//User9
public function checkStock(Request $request)
{
    $shop = Shope::find($request->shop_id);

    foreach ($request->products as $product) {
        // فحص الكمية في جدول الـ Pivot للمحل
        $productInShop = $shop->products()->where('product_id', $product['product_id'])->first();

        if (!$productInShop || $productInShop->pivot->qunity < $product['quantity']) {
            return response()->json([
                'message' => 'الكمية غير متوفرة في المخزون للمنتج ذو المعرف: ' . $product['product_id']
            ], 400);
        }
    }

    return response()->json([
        'message' => 'المنتجات متوفرة ويمكن إتمام الطلب'
    ]);
}




//User11

public function showOrderDetails($id)
{

    $order = Order::with(['User', 'Shope', 'Product'])->find($id);

    if (!$order) {
        return response()->json([
            'message' => 'Order not found'
        ], 404);
    }


    return response()->json([
        'order_id'    => $order->id,
        'status'      => $order->stat,
        'total_price' => $order->price,
        'date'        => $order->date,
        'time'        => $order->time,
        'customer'    => [
            'customer_id'   => $order->User ? $order->User->id : null,
            'customer_name' => $order->User ? $order->User->name : null,
        ],
        'shop'        => [
            'shop_id'   => $order->Shope ? $order->Shope->id : null,
            'shop_name' => $order->Shope ? $order->Shope->name : null,
        ],
        'products'    => $order->Product->map(function ($p) {
            return [
                'product_id'   => $p->id,
                'product_name' => $p->name,
                'price'        => $p->price,
                'quantity'     => $p->pivot->qunity ?? null,
                'total'        => $p->price * ($p->pivot->qunity ?? 0),
            ];
        })
    ]);
}
}