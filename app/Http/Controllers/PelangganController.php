<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::latest()->get();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        Pelanggan::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat
        ]);

        return redirect('/pelanggan')
            ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat
        ]);

        return redirect('/pelanggan')
            ->with('success','Data berhasil diubah');
    }

  public function destroy($id)
{
    $pelanggan = Pelanggan::findOrFail($id);

    $memilikiTransaksi = \App\Models\TransaksiRental::where('pelanggan_id', $id)->exists();

    if ($memilikiTransaksi) {
        return redirect('/pelanggan')
            ->with('error', 'Data pelanggan tidak dapat dihapus karena memiliki riwayat transaksi.');
    }

    $pelanggan->delete();

    return redirect('/pelanggan')
        ->with('success', 'Data pelanggan berhasil dihapus.');
}
}