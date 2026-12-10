<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{ use HasFactory;
       protected $fillable = ['id','name','price','statuse','photo','category_id','shope_id'];
       protected $hidden = ['created_at','updated_at','category_id']; 
       
      public function shopes(){

        return $this->belongsToMany(Shope::class,'product_shope');
}
      public function category(){

        return $this->belongsTo(Category::class);
}

}
