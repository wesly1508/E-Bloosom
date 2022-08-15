<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('my-account', compact('user'));
    }
    public function update(Request $request)
    {
        //validasi form
        $validasi =     $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'first_name' => 'required',
            'last_name' => 'required',
        ]);
        // dd($request->all());
        //jika ada yang kosong
        if($request->name == null || $request->email == null || $request->first_name == null || $request->last_name == null){
            dd('Data tidak boleh kosong');
            Session::flash('message', 'Data tidak boleh kosong');
            return redirect()->back()->with('error', 'Data tidak boleh kosong');
        }

        if ($request->current_password) {
            if (!Hash::check($request->current_password, auth()->user()->password)) {
                Session::flash('message', 'Password lama salah');
                return redirect()->back()->with('error', 'Password lama salah');
            }
            if($request->new_password == null || $request->confirm_password == null){
                Session::flash('message', 'Password baru tidak boleh kosong');
                return redirect()->back()->with('error', 'Password baru tidak boleh kosong');
            }
            if($request->new_password != $request->confirm_password){
                Session::flash('message', 'Password baru tidak sama');
                return redirect()->back()->with('error', 'Password baru tidak sama');
            }
            $user = auth()->user();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->password = Hash::make($request->new_password);
            $user->save();
        }else{
            $user = auth()->user();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->save();
        }
        Session::flash('message', 'Data berhasil diupdate');
        return redirect()->back()->with('success', 'Data berhasil diupdate');
    }
}