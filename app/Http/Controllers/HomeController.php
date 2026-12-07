<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('layout.age.home');
    }

    /**
     * Menampilkan halaman katalog collections statis.
     */
    public function collectionsPage()
    {
        return view('layout.age.collections');
    }
}
