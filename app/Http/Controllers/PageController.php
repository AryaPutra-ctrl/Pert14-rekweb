<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class PageController extends Controller
{
    /** Soal 2: Route / (Dashboard) */
    public function dashboard()
    {
        return view('dashboard', [
            'totalProduk'   => Product::count(),
            'totalKategori' => Category::count(),
        ]);
    }

    /** Soal 4: Route /about (identitas pengembang) */
    public function about()
    {
        $fotoPath = 'images/foto-profil.jpg';   // simpan fotonya di public/images/foto-profil.jpg

        $developer = [
            'nama'          => 'Arya Putra',
            'nim'           => '251011700542',
            'prodi'         => 'Sistem Informasi',
            'ttl'           => 'Isi tempat, tanggal lahir',   // TODO: ganti dengan data asli
            'kontak'        => 'Isi email / no. telp',        // TODO: ganti dengan data asli
            'foto'          => file_exists(public_path($fotoPath)) ? asset($fotoPath) : null,
        ];

        return view('about', compact('developer'));
    }
}
