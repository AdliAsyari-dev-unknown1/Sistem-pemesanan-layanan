<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PemesananController extends Controller
{
 public function index(Request $request)
{
    $query = Pemesanan::with(['pelanggan', 'layanan']);

    // Pencarian nama pelanggan
    if ($request->filled('search')) {
        $query->whereHas('pelanggan', function ($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->search . '%');
        });
    }

    // Filter status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $pemesanans = $query->latest()->get();

    return view('pemesanans.index', compact('pemesanans'));
}

    public function create()
{
    $pelanggans = Pelanggan::all();
    $layanans = Layanan::all();

    return view('pemesanans.create', compact(
        'pelanggans',
        'layanans'
    ));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'pelanggan_id' => 'required|exists:pelanggans,id',
        'layanan_id' => 'required|exists:layanans,id',
        'tanggal' => 'required|date',
        'status' => 'required',
        'catatan' => 'nullable',
    ]);

    Pemesanan::create($validated);

    return redirect('/pemesanan');
}

public function edit($id)
{
    $pemesanan = Pemesanan::findOrFail($id);

    $pelanggans = Pelanggan::all();
    $layanans = Layanan::all();

    return view('pemesanans.edit', compact(
        'pemesanan',
        'pelanggans',
        'layanans'
    ));
}


public function update(Request $request, $id)
{
    $validated = $request->validate([
        'pelanggan_id' => 'required|exists:pelanggans,id',
        'layanan_id' => 'required|exists:layanans,id',
        'tanggal' => 'required|date',
        'status' => 'required',
        'catatan' => 'nullable',
    ]);

    $pemesanan = Pemesanan::findOrFail($id);

    $pemesanan->update($validated);

    return redirect('/pemesanan');
}

public function destroy($id)
{
    $pemesanan = Pemesanan::findOrFail($id);

    $pemesanan->delete();

    return redirect('/pemesanan');
}

public function show($id)
{
    $pemesanan = Pemesanan::with(['pelanggan', 'layanan'])
        ->findOrFail($id);

    return view('pemesanans.show', compact('pemesanan'));
}

}