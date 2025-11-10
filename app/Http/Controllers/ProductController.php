<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $produk = [
            ['nama' => 'Laptop', 'harga' => 10000000],
            ['nama' => 'Smartphone', 'harga' => 5000000],
            ['nama' => 'Headset', 'harga' => 300000],
            ['nama' => 'Keyboard', 'harga' => 250000],
            ['nama' => 'Mouse', 'harga' => 150000],
        ];

        return view('produk.index', compact('produk'));
    }
}
