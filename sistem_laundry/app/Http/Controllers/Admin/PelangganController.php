<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $pelanggan = Pelanggan::query()
            ->withCount('transaksi')
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('telepon', 'like', "%{$cari}%")))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan', 'cari'));
    }

    public function create()
    {
        return view('admin.pelanggan.form', ['pelanggan' => new Pelanggan]);
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validasi($request));

        return redirect()->route('admin.pelanggan.index')->with('sukses', 'Pelanggan ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $riwayat = $pelanggan->transaksi()->latest('id')->paginate(10);

        return view('admin.pelanggan.show', compact('pelanggan', 'riwayat'));
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request, $pelanggan));

        return redirect()->route('admin.pelanggan.index')->with('sukses', 'Data pelanggan diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->transaksi()->exists()) {
            return back()->with('gagal', 'Pelanggan punya riwayat transaksi sehingga tidak bisa dihapus.');
        }

        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')->with('sukses', 'Pelanggan dihapus.');
    }

    private function validasi(Request $request, ?Pelanggan $pelanggan = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+]{8,20}$/', Rule::unique('pelanggan', 'telepon')->ignore($pelanggan)],
            'alamat' => ['nullable', 'string', 'max:255'],
        ], [
            'required' => ':attribute wajib diisi.',
            'telepon.regex' => 'Telepon berisi 8-20 karakter, hanya angka atau tanda +.',
            'telepon.unique' => 'Nomor telepon sudah terdaftar.',
        ]);
    }
}