<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Shope;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ProductShopeController extends Controller
{    /**
     * Display a listing of the resource.
     */
    public function showProduct($shopid)
    {
        $shop=Shope::find($shopid);
    if(!$shop){
        return response()->json(["message"=>"shop not found"]);
    }
    return response()->json($shop->products);
        //
    }
    public function shopstack($shopid){
         $shop=Shope::find($shopid);
    if(!$shop){
        return response()->json(["message"=>"shop not found"]);
    }
    $products=$shop->products()->get()->map(function($p)
    {
        return[
            'id'=>$p->id,
            'name'=>$p->name,
            'price'=>$p->price,
            'quantity'=>$p->pivot->quantity,
            'date'=>$p->pivot->date,  
        ];
    });
    return response()->json($products);
    }
 public function shopstack10($shopid){
         $shop=Shope::find($shopid);
    if(!$shop){
        return response()->json(["message"=>"shop not found"]);
    }
    $products=$shop->products()->where('product_shope.quantity','<',10)->get() ->map(function($p)
    {
        return[
            'id'=>$p->id,
            'name'=>$p->name,
            'price'=>$p->price,
            'quantity'=>$p->pivot->quantity
        ];
    });
    return response()->json($products);
    }







    public function productnoshop(){
        $products=Product::doesntHave('shopes')->paginate(15)->map(function($p)
        {
            return[
                'id'=>$p->id,
                'name'=>$p->name,
                'price'=>$p->price
            ];
        });
        return response()->json([
        'status'=>true,
        'count'=>count($products),    
        'data'=>$products]);

    }






    public function wherProduct($productid){
   $productid=Product::find($productid);
   if(!$productid){
    return response()->json(['message'=>'the product not found']);
   }
   $shops=$productid->shopes()->get()->unique('id')->map(function($p){
    return[
        'id'=>$p->id,
        'name'=>$p->name,
    ]
;
   });
    return response()->json($shops);
    } 


    //report  التقارير   
  
public function shopStockReport($shopId,Request $request)
 {
     $shop=Shope::find($shopId);
        if(!$shop){
            return response()->json(['message'=>'Shop not found']);
        }
        $fromDate=$request->query('fromDate');
         if(!$fromDate){
            return response()->json(['message'=>'Please enter the fromDate']);
        }
        $products=$shop->products()
        ->wherePivotBetween('date',[
            $fromDate,
            now()->toDateString()
        ])->get()->map(function($p){
            return [
                'Product_id'=>$p->id,
              'Product_name'=>$p->name,
               'Product_Price'=>$p->price,
                'Product_Quantity'=>$p->Pivot->quntity,
                'Product_Date'=>$p->Pivot->date,
                'total_price'=>$p->price * $p->Pivot->quntity
            ];
        });
        return response()->json([
            'shop_id'=>$shop->id,
            'shop_name'=>$shop->name,
            'from_date'=>$fromDate,
            'to_date'=>now()->toDateString(),
            'products_count'=>$products->count(),
            'total_quantity'=>$products->sum('Product_Quantity'),
            'total_price_all'=>$products->sum('total_price'),
            'products'=>$products


        ]);
 }
//الأستعلام عن المنتجات بين  تاريخين محددين
 
public function shopStockReports($shopId,Request $request)
 {
    $v = $request->validate([
    "fromDate"            => "required|date|max:50",
    "toDate"              =>'nullable|date|after_or_equal:fromDate'

]);
     $shop=Shope::find($shopId);
        if(!$shop){
            return response()->json(['message'=>'Shop not found']);
        }
        $fromDate=$request->query('fromDate');
         if(!$fromDate){
            return response()->json(['message'=>'Please enter the fromDate']);
        }
        $toDate=$request->query('toDate');
         if($toDate >now()->toString()){
            return response()->json(['message'=>'the todate is connot be greater']);  
         }
         
            
        $products=$shop->products()
        ->wherePivotBetween($toDate,[
            $fromDate,
            now()->toDateString()
        ])->get()->map(function($p){
            return [
                'Product_id'=>$p->id,
              'Product_name'=>$p->name,
               'Product_Price'=>$p->price,
                'Product_Quantity'=>$p->Pivot->quntity,
                'Product_Date'=>$p->Pivot->date,
                'total_price'=>$p->price * $p->Pivot->quntity
            ];
        });
        return response()->json([
            'shop_id'=>$shop->id,
            'shpo_name'=>$shop->name,
            'from_date'=>$fromDate,
            'to_date'=>now()->toDateString(),
            'products_count'=>$products->count(),
            'total_quantity'=>$products->sum('Product_Quantity'),
            'total_price'=>$products->sum('total_price'),
            'products'=>$products


        ]);


 }
 //reporte
 public function shopStockReportYear($shopId,Request $request)
 {
     $shop=Shope::find($shopId);
        if(!$shop){
            return response()->json(['message'=>'Shop not found']);
        }
        $year=$request->query('year');
         if(!$year){
            return response()->json(['message'=>'Please enter the year']);
        }
        if(!is_numeric($year) || strlen($year) != 4 || $year < 1999 || $year > 2100) {
            return response()->json(['message' => 'Invalid year format. Please enter a valid year (YYYY).']);
        }
        $year=(int) $year;
     
        $products=$shop->products()->wherePivotBetween('date',[
            "$year-01-01","$year-12-31"
        ])->get();
$monthNames=[
    1=>'كانون الثاني',
    2=>'شباط',
    3=>'أذار',
    4=>'نيسان',
    5=>'ايار',
    6=>'حزيران',
    7=>'تموز',
    8=>'آب',
    9=>'أيلول',
    10=>'تشرين الأول',
    11=>'تشرين الثاني',
    12=>'كانون الأول'
];
$report=[];
for($m=1;$m<=12;$m++)
    {
$monthP=$products->filter(function($p) use($m){
    return Carbon::parse($p->pivot->date)->month==$m;
})->groupBy('id')->map(function ($i){
$product=$i->first();
$quantity=$i->sum(function ($i){
    return (float) $i->pivot->quntity;
});
return [
    'product_id'=>$product->id,
    'product_name'=>$product->name,
    'product_price'=>$product->price,
    'product_quantity'=>$quantity,
    'total_price'=>$quantity * (float)$product->price,
];
})->values();
$report[]=[
'month'=>$m,
'monthName'=>$monthNames[$m],
'product_count'=>$monthP->count(),
'total_quantity'=>$monthP->sum('product_quantity'),
'total_price'=>$monthP->sum('product_price'),
'products'=>$monthP
];
    }
return response()->json($report);
}

public function shopProductsByPriceRange($shopId, Request $request)
{
    // 1. التحقق من وجود المتجر
    $shop = Shope::find($shopId);
    if(!$shop){
        return response()->json(['message' => 'Shop not found']);
    }

    $minPrice = $request->query('min_price');
    $maxPrice = $request->query('max_price');

    if($minPrice === null || $maxPrice === null){
        return response()->json(['message' => 'Please enter both min_price and max_price']);
    }
 
    
    $products = $shop->products()
        ->wherePivotBetween('price', [$minPrice, $maxPrice]) 
        ->get()
        ->map(function($p){
            return [
                'product_id' => $p->id,
                'product_name' => $p->name,
                'product_price' => $p->price,
                'product_quantity' => $p->pivot->quantity,
                'product_date' => $p->pivot->date,
                'total_price' => $p->price * $p->pivot->quantity,
            ];
        })->values();

     
    return response()->json([
        'shop_id' => $shop->id,
        'shop_name' => $shop->name,
        'min_price' => $minPrice,
        'max_price' => $maxPrice,
        'products_count' => $products->count(),
        'products' => $products
    ]);
} 


//المنتجات التي قاربت كميتها على النفاذ
    
 public function shopsQuantityRange($shopid ,Request $request){
         $shop=Shope::find($shopid);
    if(!$shop){
        return response()->json(["message"=>"shop not found"]);
    }
    $R=$request->a;
    $products=$shop->products()->wherePivot('quantity','<',$R)->map(function($p)
    {
        return[
            'id'=>$p->id,
            'name'=>$p->name,
            'price'=>$p->price,
            'quantity'=>$p->pivot->quantity,
        ];
    });
    return response()->json($products);
    }
//المنتجات الغير موجودة في محل معين

    public function wherProductShop($shopId){
         
     $shop=Shope::find($shopId);
        if(!$shop){
            return response()->json(['message'=>'Shop not found']);
        }
    $p=Product::whereDosentHave('shopes',function($query) use($shopId)
    {
        $query->where('shopes.id',$shopId);
    })->get()->map(function($product)
    {
        return[
            'id'=>$product->id,
            'name'=>$product->name,
        ];
    });
   
    return response()->json($p);
    }
 
//ترجع كل البضاعة في جميع المتاجر
 public function allshopsStock(){
    $shop=Shope::with('Products')->get();
    $report=$shop->map(function ($s) {

                $products=$s->Products->
                where('pivot.quntity','>',0)->map(function ($p){
                    return[
                        'product_id'=>$p->id,
                        'product_name'=>$p->name,
                        'product_price'=>$p->price,
                        'product_quantity'=> $p->pivot->quntity,
                        'total_price'=>$p->pivot->quntity * $p->price
                    ];
                        })->values();
        return[
            'shop_id'=>$s->id,
            'shop_name'=>$s->name,
            'products_count'=>$products->count(),
            'toatal_quantity'=>$products->sum('product_quantity'),
            'toatal_price_shop'=>$products->sum('total_price'),
            'products'=>$products

        ];
    });
    return response()->json([
        'shop_count'=>$report->count(),
        'total_quantity_shop'=>$report->sum('toatal_quantity'),
         'toatal_price_All'=>$report->sum('toatal_price_shop'),
       'shops'=> $report
    ]);
}

//
public function lowStockProducts($shopId, Request $request)
{
    $shop = Shope::find($shopId);

    if (!$shop) {
        return response()->json([
            'message' => 'Shop not found'
        ], 404);
    }

    $limit = $request->query('limit', 5);

    if (!is_numeric($limit) || $limit < 1) {
        return response()->json([
            'message' => 'Invalid quantity limit'
        ], 422);
    }

    $products = $shop->products()
        ->wherePivot('quntity', '>', 0)
        ->wherePivot('quntity', '<=', $limit)
        ->get()
        ->map(function ($product) {
            return [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'quantity' => $product->pivot->quntity
            ];
        });

    return response()->json([
        'shop_id' => $shop->id,
        'shop_name' => $shop->name,
        'limit' => $limit,
        'products_count' => $products->count(),
        'products' => $products
    ]);
}

public function unavailableProducts($shopId)
{
    $shop = Shope::find($shopId);

    if (!$shop) {
        return response()->json([
            'message' => 'Shop not found'
        ], 404);
    }

    $products = Product::whereDoesntHave('shops', function ($query) use ($shopId) {
        $query->where('shops.id', $shopId);
    })
    ->get()
    ->map(function ($product) {
        return [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->price
        ];
    });

    return response()->json([
        'shop_id' => $shop->id,
        'shop_name' => $shop->name,
        'unavailable_products_count' => $products->count(),
        'products' => $products
    ]);
}

 }

/*    }
 public function shopstack10($shopid){
         $shop=Shope::find($shopid);
    if(!$shop){
        return response()->json(["message"=>"shop not found"]);
    }
    $products=$shop->products->wherePivot('quantity','>',10)->map(function($p)
    {
        return[
            'id'=>$p->id,
            'name'=>$p->name,
            'price'=>$p->price,
            'quantity'=>$p->pivot->quantity,
        ];
    });
    return response()->json($products);
    } */ 
