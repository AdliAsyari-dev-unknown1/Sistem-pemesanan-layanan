<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pemesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLayanan = Layanan::count();

        $totalPelanggan = Pelanggan::count();

        $totalPemesanan = Pemesanan::count();
$pemesananMenunggu = Pemesanan::where(
    'status',
    'Menunggu'
)->count();

$pemesananDiproses = Pemesanan::where(
    'status',
    'Diproses'
)->count();

$pemesananSelesai = Pemesanan::where(
    'status',
    'Selesai'
)->count();

        $pemesananTerbaru = Pemesanan::with([
            'pelanggan',
            'layanan'
        ])
        ->latest()
        ->take(5)
        ->get();

      return view('dashboard', compact(
    'totalLayanan',
    'totalPelanggan',
    'totalPemesanan',
    'pemesananMenunggu',
    'pemesananDiproses',
    'pemesananSelesai',
    'pemesananTerbaru'
));
    }
}