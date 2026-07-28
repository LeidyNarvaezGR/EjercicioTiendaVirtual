<?php

namespace App\Http\Controllers;

use App\Models\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    public function create() {
        return view('Options.create');
    }

    public function store(Request $request) {
        $Option = new Option();
        $Option->option_name = $request->option_name;
        $Option->save();

        return $Option;
    }
}
