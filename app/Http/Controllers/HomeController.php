<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;

class HomeController extends Controller
{
    public function index()
    {
        $total = Pengaduan::count();
        $baru = Pengaduan::forWorkflowStatus('baru')->count();
        $diproses = Pengaduan::forWorkflowStatus('diproses')->count();
        $selesai = Pengaduan::forWorkflowStatus('selesai')->count();

        return view('welcome', compact('total', 'baru', 'diproses', 'selesai'));
    }
}