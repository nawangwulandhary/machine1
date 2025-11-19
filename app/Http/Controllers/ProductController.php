<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        // Contoh data produk hardcoded (karena kamu tidak pakai database)
        $products = [
            [
                'name' => 'Kripik Pisang',
                'price' => 20000,
                'image' => '/images/kripik-pisang.jpg',
            ],
          
        ];

        return view('products', compact('products'));
    }
}
