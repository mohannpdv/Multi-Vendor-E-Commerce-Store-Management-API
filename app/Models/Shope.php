<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shope extends Model
{ use HasFactory;
      protected $fillable = ['id','name','address','time','phone','photo','city_id','isOpen'];
      protected $hidden = ['created_at','updated_at']; 


      public function City(){
        return $this->belongsTo(City::class);
      }
      

      public function Products(){

        return $this->belongsToMany(Product::class,'product_shope','shope_id','product_id')->withpivot('quantity');
}

      public function stackholder(){
        return $this->belongsTo(stackholder::class);
      }
}