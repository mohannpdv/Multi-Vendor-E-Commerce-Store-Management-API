<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class stackholder extends Model
{
    use HasFactory ,HasApiTokens;
      protected $fillable=[
        'name',
        'password',
        'email',

    ];
    //

     public function stackholder(){
        return $this->hasMany(Shope::class);
      }

}
