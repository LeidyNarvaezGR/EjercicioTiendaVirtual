<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
     public function create() {
        return view('Customer.create');
    }

    public function store(Request $request) {
        $Customer = new Customer();
        $Customer->email = $request->email;
        $Customer->password = $request->password;
        $Customer->full_name = $request->full_name;
        $Customer->billing_address= $request->billing_address;
        $Customer->default_shipping_address = $request->default_shipping_address;
        $Customer->country = $request->country;
        $Customer->phone = $request->phone;
        $Customer->save();

        return $Customer;
    }
}
