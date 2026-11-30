<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::latest()->paginate(10);

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'telepon' => 'required|string|max:20|unique:pelanggan,telepon',
            'alamat' => 'nullable|string|max:255',
        ]);

        Pelanggan::create($request->only([
            'nama',
            'telepon',
            'alamat',
        ]));

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'telepon' => [
                'required',
                'string',
                'max:20',
                Rule::unique('pelanggan', 'telepon')
                    ->ignore($pelanggan->id),
            ],
            'alamat' => 'nullable|string|max:255',
        ]);

        $pelanggan->update($request->only([
            'nama',
            'telepon',
            'alamat',
        ]));

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->transaksi()->exists()) {
            return back()->with(
                'error',
                'Pelanggan tidak dapat dihapus karena memiliki transaksi.'
            );
        }

        $pelanggan->delete();

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
