<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ViewMitraController extends Controller
{
    public function index()
    {
        // Ambil semua produk dari database menggunakan model Product
        $products = Product::all();

        // Tampilkan halaman my-account dan kirim data produk ke dalamnya
        return view('index-mitra')->with('products', $products);
    }

    public function index2()
    {
        // Ambil semua produk dari database menggunakan model Product
        $products = Product::all();

        // Tampilkan halaman my-account dan kirim data produk ke dalamnya
        return view('product-mitra')->with('products', $products);
    }
}