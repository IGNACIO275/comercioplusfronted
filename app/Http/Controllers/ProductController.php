<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
   public function index()
{
    $response = Http::get('http://127.0.0.1:8000/api/product');
    $products = $response->json()['data']; // 👈 aquí extraemos solo "data"
    return view('products.index', compact('products'));
}
}
