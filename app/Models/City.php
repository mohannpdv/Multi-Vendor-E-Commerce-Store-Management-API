<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
  use HasFactory;
      protected $fillable = ['id','name'];



      public function Shope(){

        return $this->hasMany(Shope::class);
      }
}
