<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Order extends Model
{  use HasFactory;

protected $fillable = ['name','user_id','price'];


  public function Product()
  {
   return $this->belongsToMany(Product::class,'order_item','order_id','product_shope_id' )
   ->using("Illuminate\Database\Eloquent\Relations\Pivot")
   ->withPivot('quantity')->withTimestamps(); 


  }
  
  public function Shope()
  {
   return $this->belongsToMany(Shope::class,'order_id','product_shope_id' )
   ->using('pivot')
   ->withPivot('quantity')->withTimestamps();
}
public function User(){

        return $this->belongsTo(User::class);
      }
}