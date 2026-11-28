<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Dasbor</h2>
                <p class="text-sm text-gray-500">
                    Selamat datang, {{ Auth::user()->name }}.
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="window.location.reload()"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Muat ulang
                </button>
                @if (Route::has('pelanggans.create'))
                    <a href="{{ route('pelanggans.create') }}"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">
                        + Tambah Pelanggan
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Kartu statistik --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['Total Pelanggan', $total, 'Seluruh data', 'border-indigo-500'],
                    ['Hari Ini', $hariIni, 'Pelanggan baru', 'border-green-500'],
                    ['Minggu Ini', $mingguIni, 'Sejak awal minggu', 'border-yellow-500'],
                    ['Bulan Ini', $bulanIni, 'Bulan lalu: ' . $bulanLalu, 'border-pink-500'],
                ] as [$judul, $nilai, $keterangan, $warna])
                    <div class="rounded-xl border-l-4 {{ $warna }} bg-white p-5 shadow-sm">
                        <p class="text-sm text-gray-500">{{ $judul }}</p>
                        <p class="mt-2 text-3xl font-bold text-gray-800">{{ number_format($nilai, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $keterangan }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Grafik --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-xl bg-white p-5 shadow-sm lg:col-span-2">
                    <h3 class="mb-4 font-semibold text-gray-800">Pertumbuhan Pelanggan (12 Bulan)</h3>
                    <div class="relative h-72">
                        <canvas id="grafikPertumbuhan"></canvas>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <h3 class="mb-4 font-semibold text-gray-800">Performa Bulan Ini</h3>

                    @if (is_null($pertumbuhan))
                        <p class="text-2xl font-bold text-gray-400">Belum ada pembanding</p>
                    @else
                        <p class="text-4xl font-bold {{ $pertumbuhan >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $pertumbuhan > 0 ? '+' : '' }}{{ $pertumbuhan }}%
                        </p>
                        <p class="text-sm text-gray-500">dibanding bulan lalu</p>
                    @endif

                    <div class="relative mt-6 h-40">
                        <canvas id="grafikBanding"></canvas>
                    </div>
                </div>
            </div>

            {{-- Tabel dan aktivitas --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-xl bg-white p-5 shadow-sm lg:col-span-2">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h3 class="font-semibold text-gray-800">10 Pelanggan Terbaru</h3>
                        <input type="search" id="cariPelanggan" placeholder="Cari di tabel..."
                            class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                                <tr>
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Telepon</th>
                                    <th class="px-4 py-3">Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($pelangganTerbaru as $pelanggan)
                                    <tr class="baris-pelanggan hover:bg-gray-50">
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 font-medium text-gray-800">{{ $pelanggan->nama ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $pelanggan->email ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $pelanggan->telepon ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $pelanggan->created_at?->format('d/m/Y') ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-gray-400">Belum ada pelanggan.</td>
                                    </tr>
                                @endforelse
                                <tr id="tidakDitemukan" class="hidden">
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-400">Data tidak ditemukan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <h3 class="mb-4 font-semibold text-gray-800">Aktivitas Terbaru</h3>
                    <ul class="space-y-4">
                        @forelse ($pelangganTerbaru->take(5) as $pelanggan)
                            <li class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-700">
                                    {{ mb_strtoupper(mb_substr($pelanggan->nama ?? '?', 0, 1)) }}
                                </span>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ $pelanggan->nama ?? '-' }}</p>
                                    <p class="text-xs text-gray-400">
                                        Mendaftar {{ $pelanggan->created_at?->locale('id')->diffForHumans() ?? '-' }}
                                    </p>
                                </div>
                            </li>
                        @empty
                            <li class="text-sm text-gray-400">Belum ada aktivitas.</li>
                        @endforelse
                    </ul>

                    <a href="{{ route('profile.edit') }}"
                        class="mt-6 block rounded-lg bg-gray-100 px-4 py-2 text-center text-sm text-gray-700 hover:bg-gray-200">
                        Kelola Profil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        const opsi = {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        };

        new Chart(document.getElementById('grafikPertumbuhan'), {
            data: {
                labels: @json($grafikLabel),
                datasets: [
                    { type: 'line', label: 'Total kumulatif', data: @json($grafikTotal), borderColor: '#ec4899', backgroundColor: '#ec4899', tension: 0.3 },
                    { type: 'bar', label: 'Pelanggan baru', data: @json($grafikBaru), backgroundColor: '#6366f1', borderRadius: 6 }
                ]
            },
            options: opsi
        });

        new Chart(document.getElementById('grafikBanding'), {
            type: 'bar',
            data: {
                labels: ['Bulan lalu', 'Bulan ini'],
                datasets: [{ data: [{{ $bulanLalu }}, {{ $bulanIni }}], backgroundColor: ['#d1d5db', '#6366f1'], borderRadius: 6 }]
            },
            options: { ...opsi, plugins: { legend: { display: false } } }
        });

        document.getElementById('cariPelanggan').addEventListener('input', function () {
            const kata = this.value.toLowerCase();
            const baris = document.querySelectorAll('.baris-pelanggan');
            let cocok = 0;

            baris.forEach(function (tr) {
                const tampil = tr.textContent.toLowerCase().includes(kata);
                tr.classList.toggle('hidden', !tampil);
                if (tampil) cocok++;
            });

            document.getElementById('tidakDitemukan').classList.toggle('hidden', baris.length === 0 || cocok > 0);
        });
    </script>
</x-app-layout>
