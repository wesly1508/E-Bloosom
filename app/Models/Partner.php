<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $table = 'mitras'; // Menghubungkan model dengan tabel 'mitras'


    protected $fillable = ['name', 'store_name', 'email'];

    protected $guarded = []; // Tandai field-field yang tidak diizinkan untuk diisi secara massal





    // Metode untuk mendapatkan alamat dan linktree berdasarkan email
    public static function getAddressAndLinktreeByEmail($email)
    {
        // Lakukan query untuk mendapatkan data mitra berdasarkan email
        $partner = Partner::where('email', $email)->first();

        // Jika mitra ditemukan, kembalikan data alamat dan linktree
        if ($partner) {
            return [
                'address' => $partner->address,
                'linktree' => $partner->linktree,
                'phone_number' => $partner->phone_number,
            ];
        }

        // Jika mitra tidak ditemukan, kembalikan null
        return null;
    }
}