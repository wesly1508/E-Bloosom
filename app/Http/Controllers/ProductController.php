<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;




class ProductController extends Controller
{



    // public function index()
    // {
    //     // Ambil semua produk dari database
    //     $products = DB::table('mitras')->get();

    //     // Tampilkan halaman my-account dan kirim data produk ke dalamnya
    //     return view('katalog-mitra')->with('products', $products);
    // }


    public function index()
    {
        // Ambil semua produk dari database menggunakan model Product
        $products = Product::all();

        // Tampilkan halaman my-account dan kirim data produk ke dalamnya
        return view('katalog-mitra')->with('products', $products);
    }

    public function store(Request $request)
    {
        // Validasi data yang diterima dari form
        $validatedData = $request->validate([
            'product_image' => 'required|image',
            'product_title' => 'required|string|max:255',
            'product_description' => 'required|string',
            'product_price' => 'required|numeric|min:0',
            'store_name' => 'required|string', // pastikan kolom store_name validasi disertakan
        ]);

        // Mengambil file gambar dari form dan menyimpannya
        $imagePath = $request->file('product_image')->store('product_images');

        // Membuat produk baru menggunakan model Product
        $product = new Product();
        $product->image = $imagePath;
        $product->title = $request->input('product_title');
        $product->description = $request->input('product_description');
        $product->price = $request->input('product_price');
        $product->store_name = $request->input('store_name'); // pastikan nilai store_name dimasukkan
        $product->save();

        // Redirect kembali dengan pesan sukses jika berhasil
        return redirect()->back()->with('success', 'Product added successfully');
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'image' => 'nullable|image',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'store_name' => 'required|string|max:255', // Nama Toko
            'name' => 'required|string|max:255', // Nama
            'email' => 'required|email', // Email
            'address' => 'required|string', // Alamat
            'phone_number' => 'required|string', // Nomor Telepon
            'linktree' => 'nullable|string', // Linktree
        ]);

        // Ambil data produk yang akan diupdate menggunakan model Mitra
        $mitra = product::findOrFail($id);

        // Perbarui data produk
        if ($request->hasFile('image')) {
            $mitra->image = $request->file('image')->store('images/mitras', 'public');
        }
        $mitra->title = $request->input('title');
        $mitra->description = $request->input('description');
        $mitra->price = $request->input('price');
        $mitra->store_name = $request->input('store_name'); // Nama Toko
        $mitra->name = $request->input('name'); // Nama
        $mitra->email = $request->input('email'); // Email
        $mitra->address = $request->input('address'); // Alamat
        $mitra->phone_number = $request->input('phone_number'); // Nomor Telepon
        $mitra->linktree = $request->input('linktree'); // Linktree
        $mitra->save();

        // Redirect atau response sesuai kebutuhan
        return redirect()->back()->with('success', 'Mitra updated successfully!');
    }



    // public function update(Request $request, $id)
    // {
    //     // Validasi input
    //     $request->validate([
    //         'product_image' => 'nullable|image',
    //         'product_title' => 'required|string|max:255',
    //         'product_description' => 'required|string',
    //         'product_price' => 'required|numeric',
    //     ]);

    //     // Ambil data produk yang akan diupdate menggunakan model Product
    //     $product = Product::findOrFail($id);

    //     // Perbarui data produk
    //     if ($request->hasFile('product_image')) {
    //         $product->image = $request->file('product_image')->store('images/users', 'public');
    //     }
    //     $product->title = $request->input('product_title');
    //     $product->description = $request->input('product_description');
    //     $product->price = $request->input('product_price');
    //     $product->save();

    //     // Redirect atau response sesuai kebutuhan
    //     return redirect()->back()->with('success', 'Product updated successfully!');
    // }

    public function destroy($id)
    {
        // Hapus data produk menggunakan model Product
        $product = Product::findOrFail($id);
        $product->delete();

        // Redirect atau response sesuai kebutuhan
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }

    public function edit($id)
    {
        // Temukan produk yang akan diubah berdasarkan ID
        $product = Product::findOrFail($id);

        // Tampilkan halaman edit dan kirim data produk ke dalamnya
        return view('edit-product')->with('product', $product);
    }

    public function show($id)
    {
        // Temukan produk berdasarkan ID menggunakan model Product
        $product = Product::findOrFail($id);

        // Tampilkan halaman detail produk dan kirim data produk ke dalamnya
        return view('product-mitra')->with('product', $product);
    }

}