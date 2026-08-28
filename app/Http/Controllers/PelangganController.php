<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;


class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::latest()->get();

        return view('pelanggans.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Pelanggan::create($validated);

        return redirect('/pelanggan');
    }

    public function edit($id)
{
    $pelanggan = Pelanggan::findOrFail($id);

    return view('pelanggans.edit', compact('pelanggan'));
}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'telepon' => 'nullable|string|max:20',
        'alamat' => 'nullable|string',
    ]);

    $pelanggan = Pelanggan::findOrFail($id);

    $pelanggan->update($validated);

    return redirect('/pelanggan');
}

public function destroy($id)
{
    $pelanggan = Pelanggan::findOrFail($id);

    $pelanggan->delete();

    return redirect('/pelanggan');
}

public function show($id)
{
    $pelanggan = Pelanggan::findOrFail($id);

    return view('pelanggans.show', compact('pelanggan'));
}
}