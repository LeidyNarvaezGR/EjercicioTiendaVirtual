<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
 public function create() {
        return view('Categories.create');
    }

    public function store(Request $request) {
        $Category = new Category();
        $Category->name = $request->name;
        $Category->description = $request->description;
        $Category->save();

        return $Category;
    }
}
