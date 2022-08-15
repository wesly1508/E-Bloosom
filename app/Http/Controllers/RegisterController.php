<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mitra;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required',
            'store_name' => 'required',
            'phone_number' => 'required',
            'email' => 'required|email|unique:mitras',
            'password' => 'required|min:6',
        ]);

        // Simpan data
        Mitra::create([
            'name' => $request->name,
            'store_name' => $request->store_name,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        // Redirect setelah registrasi berhasil
        return redirect()->route('login')->with('success', 'Registration successful! Please login.')->with('name', $request->name);

    }
}