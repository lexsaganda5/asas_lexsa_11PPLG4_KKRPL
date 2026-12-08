<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //Menampilkan halaman dashboard
    public function index()
    {
        return view('portofolio.dashboard');
    }

    //Menampilkan halaman data guru 
    public function guru()
    {
        return view('portofolio.guru');
    }

    //Menampilkan halaman about
    public function about()
    {
        return view('portofolio.about');
    }
}
