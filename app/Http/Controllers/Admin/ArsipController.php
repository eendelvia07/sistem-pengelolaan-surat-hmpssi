<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;

class ArsipController extends Controller
{
    public function index()
    {
        $suratMasuk = SuratMasuk::latest()->get();

        $suratKeluar = SuratKeluar::latest()->get();

        $totalSuratMasuk = SuratMasuk::count();

        $totalSuratKeluar = SuratKeluar::count();

        $totalArsip = $totalSuratMasuk + $totalSuratKeluar;

        return view('admin.arsip.index', compact(
            'suratMasuk',
            'suratKeluar',
            'totalSuratMasuk',
            'totalSuratKeluar',
            'totalArsip'
        ));
    }
}