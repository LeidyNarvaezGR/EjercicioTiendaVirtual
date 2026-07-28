<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
     protected $fillable = [
        'email',
        'password',
        'full_name',
        'blling_address',
        'default_shipping_address',
        'country',
        'phone'
        
        
    ];
    public function Orders(){
        return $this->hasMany('App\Models\Order');
    }
}
