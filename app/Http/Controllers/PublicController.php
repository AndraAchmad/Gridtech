<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Menampilkan halaman utama
    public function home()
    {
        return view('home');
    }

    // Menampilkan halaman tentang kami
    public function about()
    {
        return view('about');
    }

    // Menampilkan halaman layanan/produk
    public function services()
    {
        return view('services');
    }
}