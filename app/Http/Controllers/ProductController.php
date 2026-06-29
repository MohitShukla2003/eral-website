<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
     public function index()
{
    return view('products.products');
}

public function show()
{
    return view('products-detail.products-detail');
}
}
