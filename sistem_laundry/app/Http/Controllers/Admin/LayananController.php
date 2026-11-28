<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $layanan = Layanan::query()
            ->withCount('detail')
            ->when($cari !== '', fn ($q) => $q->where('nama', 'like', "%{$cari}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan.index', compact('layanan', 'cari'));
    }

    public function create()
    {
        return view('admin.layanan.form', [
            'layanan' => new Layanan(['satuan' => 'kg', 'durasi_jam' => 48, 'aktif' => true]),
        ]);
    }

    public function store(Request $request)
    {
        Layanan::create($this->validasi($request));

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.form', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $this->validasi($request, $layanan);

        // Mengganti satuan akan merusak arti angka pada transaksi lama.
        if ($data['satuan'] !== $layanan->satuan && $layanan->detail()->exists()) {
            return back()->withInput()->withErrors([
                'satuan' => 'Satuan tidak bisa diubah karena layanan sudah dipakai. Buat layanan baru.',
            ]);
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->detail()->exists()) {
            return back()->with('gagal', 'Layanan sudah dipakai di transaksi. Nonaktifkan saja lewat tombol Ubah.');
        }

        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan dihapus.');
    }

    private function validasi(Request $request, ?Layanan $layanan = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('layanan', 'nama')->ignore($layanan)],
            'satuan' => ['required', Rule::in(['kg', 'pcs'])],
            'tarif' => ['required', 'integer', 'min:1', 'max:10000000'],
            'durasi_jam' => ['required', 'integer', 'min:1', 'max:720'],
        ], [
            'required' => ':attribute wajib diisi.',
            'nama.unique' => 'Nama layanan sudah ada.',
        ]);

        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}