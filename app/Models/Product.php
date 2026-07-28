<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    public function Options(){
        return $this->belongsToMany('App\Models\Option', 'product_options');
    }  
    
    public function Category(){
        return $this->belongsTo('App\Models\Category');
    } 
    
    public function OrderDetails(){
        return $this->hasMany('App\Models\OrderDetail');
    }
}
