<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;

class HomeController extends Controller
{
    public function index()
    {
        $total = Pengaduan::count();
        $baru = Pengaduan::where('status', 'baru')->count();
        $diproses = Pengaduan::where('status', 'diproses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();

        return view('welcome', compact('total', 'baru', 'diproses', 'selesai'));
    }
}