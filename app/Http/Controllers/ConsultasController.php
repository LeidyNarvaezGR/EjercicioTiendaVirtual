<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;

use Illuminate\Http\Request;

class ConsultasController extends Controller
{
      public function consulta1()
    {
        return Product::with('category')->get();
    }

    public function consulta2()
    {
        return Order::with('customer')->get();
    }

    public function consulta3()
    {
        return Order::with('orderDetails')->get();
    }

    public function consulta4()
    {
        return Product::with('Options')->get();
    }
}
