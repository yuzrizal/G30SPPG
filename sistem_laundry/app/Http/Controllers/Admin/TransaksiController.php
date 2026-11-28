<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $status = (string) $request->query('status');

        $transaksi = Transaksi::query()
            ->with('pelanggan', 'detail.layanan')
            ->when(isset(Transaksi::STATUS[$status]), fn ($q) => $q->where('status', $status))
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('kode', 'like', "%{$cari}%")
                ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"))))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact('transaksi', 'cari', 'status'));
    }

    public function create(Request $request)
    {
        $transaksi = new Transaksi(['pelanggan_id' => $request->query('pelanggan_id')]);

        return $this->form($transaksi);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $transaksi = DB::transaction(function () use ($data) {
            $transaksi = new Transaksi;
            $this->simpan($transaksi, $data);

            return $transaksi;
        });

        return redirect()->route('admin.transaksi.show', $transaksi)->with('sukses', 'Transaksi dibuat.');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('pelanggan', 'detail.layanan');

        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        if (! $transaksi->bisaDiubah()) {
            return redirect()->route('admin.transaksi.show', $transaksi)
                ->with('gagal', 'Transaksi yang sudah diproses atau dibayar tidak bisa diubah.');
        }

        return $this->form($transaksi->load('detail'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $data = $this->validasi($request, $transaksi);

        DB::transaction(function () use ($transaksi, $data) {
            $terkunci = Transaksi::lockForUpdate()->findOrFail($transaksi->id);
            abort_unless($terkunci->bisaDiubah(), 409, 'Transaksi sudah tidak bisa diubah.');
            $this->simpan($terkunci, $data);
        });

        return redirect()->route('admin.transaksi.show', $transaksi)->with('sukses', 'Transaksi diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        if (! $transaksi->bisaDiubah()) {
            return back()->with('gagal', 'Transaksi yang sudah diproses atau dibayar tidak bisa dihapus.');
        }

        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')->with('sukses', 'Transaksi dihapus.');
    }

    /** Majukan status satu langkah: diterima > dicuci > selesai > diambil. */
    public function status(Request $request, Transaksi $transaksi)
    {
        $baru = $request->validate(['status' => ['required', Rule::in(array_keys(Transaksi::STATUS))]])['status'];

        if ($baru !== $transaksi->statusBerikutnya()) {
            return back()->with('gagal', 'Perubahan status tidak sesuai urutan. Muat ulang halaman.');
        }

        if ($baru === 'diambil' && ! $transaksi->lunas()) {
            return back()->with('gagal', 'Tandai lunas dulu sebelum cucian diambil.');
        }

        $transaksi->status = $baru;
        if ($baru === 'diambil') {
            $transaksi->diambil_pada = now();
        }
        $transaksi->save();

        return back()->with('sukses', "Status {$transaksi->kode} menjadi " . Transaksi::STATUS[$baru] . '.');
    }

    public function bayar(Transaksi $transaksi)
    {
        if (! $transaksi->lunas()) {
            $transaksi->dibayar_pada = now();
            $transaksi->save();
        }

        return back()->with('sukses', "{$transaksi->kode} sudah lunas.");
    }

    private function form(Transaksi $transaksi)
    {
        $dipakai = $transaksi->exists ? $transaksi->detail->keyBy('layanan_id') : collect();

        // Layanan aktif, ditambah layanan lama milik transaksi ini.
        $layanan = Layanan::where('aktif', true)
            ->orWhereIn('id', $dipakai->keys())
            ->orderBy('nama')->get()
            ->each(function ($l) use ($dipakai) {
                // Saat mengubah, pratinjau memakai tarif yang sudah tercatat.
                $l->tarif = $dipakai->get($l->id)?->tarif ?? $l->tarif;
            });

        return view('admin.transaksi.form', [
            'transaksi' => $transaksi,
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'layanan' => $layanan,
        ]);
    }

    private function validasi(Request $request, ?Transaksi $transaksi = null): array
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.layanan_id' => ['required', 'distinct', 'exists:layanan,id'],
            'items.*.jumlah' => ['required', 'numeric', 'decimal:0,2', 'min:0.1', 'max:1000'],
        ], [
            'pelanggan_id.required' => 'Pilih pelanggan.',
            'items.required' => 'Tambahkan minimal satu layanan.',
            'items.*.layanan_id.required' => 'Pilih layanan pada setiap baris.',
            'items.*.layanan_id.distinct' => 'Layanan yang sama cukup ditulis satu baris.',
            'items.*.jumlah.required' => 'Isi berat atau jumlah pakaian.',
            'items.*.jumlah.min' => 'Jumlah minimal 0,1.',
            'items.*.jumlah.decimal' => 'Jumlah maksimal 2 angka di belakang koma.',
        ]);

        $layanan = Layanan::findMany(array_column($data['items'], 'layanan_id'))->keyBy('id');
        $lama = $transaksi ? $transaksi->detail()->pluck('layanan_id')->all() : [];

        foreach ($data['items'] as $i => $item) {
            $l = $layanan[$item['layanan_id']];

            if (! $l->aktif && ! in_array($l->id, $lama)) {
                throw ValidationException::withMessages(["items.$i.layanan_id" => "Layanan {$l->nama} sudah nonaktif."]);
            }

            if ($l->satuan === 'pcs' && floor((float) $item['jumlah']) != (float) $item['jumlah']) {
                throw ValidationException::withMessages(["items.$i.jumlah" => "Jumlah pakaian untuk {$l->nama} harus bilangan bulat."]);
            }
        }

        return $data;
    }

    /** Biaya selalu dihitung di server; angka dari browser tidak dipakai. */
    private function simpan(Transaksi $transaksi, array $data): void
    {
        $layanan = Layanan::findMany(array_column($data['items'], 'layanan_id'))->keyBy('id');
        $tarifLama = $transaksi->exists ? $transaksi->detail()->pluck('tarif', 'layanan_id') : collect();

        $baris = [];
        foreach ($data['items'] as $item) {
            $l = $layanan[$item['layanan_id']];
            $tarif = (int) ($tarifLama[$l->id] ?? $l->tarif);

            $baris[] = [
                'layanan_id' => $l->id,
                'jumlah' => $item['jumlah'],
                'tarif' => $tarif,
                'subtotal' => (int) round((float) $item['jumlah'] * $tarif),
            ];
        }

        $transaksi->fill([
            'pelanggan_id' => $data['pelanggan_id'],
            'catatan' => $data['catatan'] ?? null,
        ]);
        $transaksi->total = array_sum(array_column($baris, 'subtotal'));
        $transaksi->status ??= 'diterima';
        // Estimasi mengikuti layanan dengan pengerjaan paling lama.
        $transaksi->estimasi_selesai = ($transaksi->created_at ?? now())->copy()
            ->addHours((int) $layanan->max('durasi_jam'));
        $transaksi->save();

        if (! $transaksi->kode) {
            $transaksi->kode = 'LD-' . str_pad((string) $transaksi->id, 4, '0', STR_PAD_LEFT);
            $transaksi->save();
        }

        $transaksi->detail()->delete();
        $transaksi->detail()->createMany($baris);
    }
}