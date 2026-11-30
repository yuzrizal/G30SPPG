<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StokBahan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $filter = (string) $request->query('filter');

        $semua = StokBahan::all();
        $ringkas = [
            'total'   => $semua->count(),
            'menipis' => $semua->filter->menipis()->count(),
            'aman'    => $semua->reject->menipis()->count(),
        ];

        $stok = StokBahan::query()
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('keterangan', 'like', "%{$cari}%")))
            ->when($filter === 'menipis', fn ($q) => $q->whereColumn('sisa', '<', 'min'))
            ->when($filter === 'aman', fn ($q) => $q->whereColumn('sisa', '>=', 'min'))
            ->orderByRaw('CASE WHEN sisa < min THEN 0 ELSE 1 END')
            ->orderBy('nama')
            ->get();

        return view('admin.stok.index', compact('stok', 'ringkas', 'cari', 'filter'));
    }

    public function create()
    {
        return view('admin.stok.form', ['stok' => new StokBahan(['min' => 5, 'satuan' => 'liter'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        StokBahan::create($data);

        return redirect()->route('admin.stok.index')->with('sukses', 'Stok bahan berhasil ditambahkan.');
    }

    public function edit(StokBahan $stok)
    {
        return view('admin.stok.form', compact('stok'));
    }

    public function update(Request $request, StokBahan $stok)
    {
        $data = $this->validasi($request, $stok);
        $stok->update($data);

        return redirect()->route('admin.stok.index')->with('sukses', 'Stok bahan diperbarui.');
    }

    public function sesuaikan(Request $request, StokBahan $stok)
    {
        $delta = (float) $request->validate([
            'delta' => ['required', 'numeric', 'min:-1000', 'max:1000'],
        ])['delta'];

        $stok->update(['sisa' => max(0, round($stok->sisa + $delta, 2))]);

        return back()->with('sukses', "Stok {$stok->nama} diperbarui menjadi {$stok->sisa} {$stok->satuan}.");
    }

    public function destroy(StokBahan $stok)
    {
        $stok->delete();

        return redirect()->route('admin.stok.index')->with('sukses', 'Stok bahan dihapus.');
    }

    private function validasi(Request $request, ?StokBahan $stok = null): array
    {
        return $request->validate([
            'nama'       => ['required', 'string', 'max:100', Rule::unique('stok_bahan', 'nama')->ignore($stok?->id)],
            'sisa'       => ['required', 'numeric', 'min:0', 'max:100000'],
            'min'        => ['required', 'numeric', 'min:0', 'max:100000'],
            'satuan'     => ['required', 'string', 'max:30'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'nama.required'   => 'Nama bahan wajib diisi.',
            'nama.unique'     => 'Nama bahan sudah ada.',
            'sisa.required'   => 'Jumlah sisa stok wajib diisi.',
            'min.required'    => 'Batas minimum wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
        ]);
    }
}
