<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{



    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Jika autentikasi berhasil, dapatkan email mitra yang login
            $email = $request->input('email');

            // Dapatkan data address, linktree, dan nomor telepon berdasarkan email
            $partnerData = Partner::getAddressAndLinktreeByEmail($email);

            // Simpan data tersebut di dalam sesi untuk digunakan di tempat lain dalam aplikasi
            session(['partner_data' => $partnerData]);

            // Redirect ke halaman yang sesuai setelah login berhasil
            return redirect()->intended('/index-mitra');
        }

        // Jika autentikasi gagal
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showLoginForm()
    {
        // Ambil data mitra dari sesi
        $partnerData = session('partner_data');
        return view('login', compact('partnerData'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }



    public function updateAddressAndLinktree(Request $request)
    {
        // Mengambil data mitra yang login
        $partner = Auth::user();

        // Pastikan $partner tidak null sebelum mengakses metode update()
        if ($partner) {
            $partner->address = $request->input('address');
            $partner->linktree = $request->input('linktree');
            $partner->phone_number = $request->input('phone_number');
            $partner->save();

            return redirect()->back()->with('success', 'Address and LinkTree updated successfully!');
        } else {
            // Handle jika pengguna tidak diotentikasi sebagai 'partner'
            return redirect()->back()->with('error', 'You are not authenticated as partner.');
        }
    }

    public function showEditAddressForm()
    {
        // Mendapatkan email mitra yang sedang login
        $email = auth()->user()->email;

        // Dapatkan data address, linktree, dan nomor telepon berdasarkan email
        $partnerData = \App\Models\Partner::getAddressAndLinktreeByEmail($email);

        // Simpan data tersebut di dalam sesi untuk digunakan di tempat lain dalam aplikasi
        if ($partnerData) {
            session(['partner_data' => $partnerData]);
        } else {
            // Jika data tidak ditemukan, kembalikan pesan error
            return back()->withErrors(['email' => 'Failed to retrieve partner data.']);
        }

        // Mengarahkan ke view edit-addreas.blade.php dengan menyertakan data partnerData
        return view('edit-addreas', compact('partnerData'));
    }


    public function updateAccount(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'store_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $userId = Auth::id(); // Mengambil ID pengguna yang terautentikasi
        $partner = Partner::find($userId); // Mengambil objek Partner berdasarkan ID pengguna

        if (!$partner) {
            return redirect()->back()->with('error', 'Partner not found.');
        }

        $partner->name = $request->input('name');
        $partner->store_name = $request->input('store_name');
        $partner->email = $request->input('email');

        $partner->save();

        return redirect()->back()->with('success', 'Account updated successfully!');
    }


    public function showEditPasswordForm()
    {
        return view('edit-password');
    }

    public function updatePassword(Request $request)
    {
        // Validasi input password baru
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        

        // Mendapatkan pengguna yang sedang login
        $user = Auth::user();

        // Memeriksa apakah password saat ini sesuai
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        // Memperbarui password pengguna
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Redirect dengan pesan sukses jika berhasil
        return redirect()->back()->with('success', 'Password updated successfully!');
    }







}