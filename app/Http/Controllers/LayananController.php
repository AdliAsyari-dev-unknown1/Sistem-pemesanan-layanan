<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::all();

        return view('layanans.index', compact('layanans'));
    }

    public function create()
    {
        return view('layanans.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'deskripsi' => 'nullable',
        'harga' => 'required|numeric',
        'status' => 'nullable',
    ]);

    Layanan::create([
        'nama' => $request->nama,
        'deskripsi' => $request->deskripsi,
        'harga' => $request->harga,
        'status' => $request->has('status'),
    ]);

    return redirect('/layanan');
}

public function edit($id)
{
    $layanan = Layanan::findOrFail($id);

    return view('layanans.edit', compact('layanan'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required',
        'deskripsi' => 'nullable',
        'harga' => 'required|numeric',
        'status' => 'nullable',
    ]);

    $layanan = Layanan::findOrFail($id);

    $layanan->update([
        'nama' => $request->nama,
        'deskripsi' => $request->deskripsi,
        'harga' => $request->harga,
        'status' => $request->has('status'),
    ]);

    return redirect('/layanan');
}

public function destroy($id)
{
    $layanan = Layanan::findOrFail($id);

    $layanan->delete();

    return redirect('/layanan');
}

}