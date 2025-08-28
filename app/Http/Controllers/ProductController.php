<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Laravel Sanctum maneja la sesión automáticamente si estás en el mismo dominio o con cookies
        $response = Http::withHeaders([
            'Accept' => 'application/json'
        ])->get('http://127.0.0.1:8000/api/product');

        $products = $response->json()['data'] ?? [];

        return view('products.index', compact('products'));
    }
}


