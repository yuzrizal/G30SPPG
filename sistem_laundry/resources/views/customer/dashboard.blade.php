<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Dasbor Saya</h2>
                <p class="text-sm text-gray-500">
                    Selamat datang, {{ $user->name }}.
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
            </div>
            <a href="{{ route('profile.edit') }}"
                class="rounded-lg bg-indigo-600 px-4 py-2 text-center text-sm text-white hover:bg-indigo-700">
                Edit Profil
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            @unless ($pelanggan)
                <div class="rounded-xl border border-yellow-300 bg-yellow-50 p-4 text-sm text-yellow-800">
                    @if ($user->email_verified_at)
                        Data pelanggan untuk akun ini belum tersedia. Silakan hubungi admin.
                    @else
                        Verifikasi email Anda terlebih dahulu untuk melihat data pelanggan.
                    @endif
                </div>
            @endunless

            {{-- Kartu ringkasan --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['Status Akun', $pelanggan ? 'Terdaftar' : 'Belum terhubung', 'Data pelanggan', 'border-indigo-500'],
                    ['Bergabung Sejak', $bergabung?->format('d/m/Y') ?? '-', 'Tanggal pendaftaran', 'border-green-500'],
                    ['Lama Bergabung', $bergabung?->locale('id')->diffForHumans(null, true) ?? '-', 'Sampai hari ini', 'border-yellow-500'],
                    ['Kelengkapan Data', $kelengkapan . '%', 'Nama, email, telepon', 'border-pink-500'],
                ] as [$judul, $nilai, $keterangan, $warna])
                    <div class="rounded-xl border-l-4 {{ $warna }} bg-white p-5 shadow-sm">
                        <p class="text-sm text-gray-500">{{ $judul }}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-800">{{ $nilai }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $keterangan }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                {{-- Data diri --}}
                <div class="rounded-xl bg-white p-5 shadow-sm lg:col-span-2">
                    <div class="mb-6 flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xl font-semibold text-indigo-700">
                            {{ mb_strtoupper(mb_substr($pelanggan?->nama ?? $user->name, 0, 1)) }}
                        </span>
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $pelanggan?->nama ?? $user->name }}</h3>
                            <p class="text-sm text-gray-500">Data Diri</p>
                        </div>
                    </div>

                    <dl class="divide-y divide-gray-100 text-sm">
                        @foreach ([
                            'Nama' => $pelanggan?->nama,
                            'Email' => $pelanggan?->email ?? $user->email,
                            'Telepon' => $pelanggan?->telepon,
                            'Terdaftar' => $bergabung?->locale('id')->translatedFormat('d F Y'),
                        ] as $label => $isi)
                            <div class="grid grid-cols-1 gap-1 py-3 sm:grid-cols-3">
                                <dt class="text-gray-500">{{ $label }}</dt>
                                <dd class="break-words font-medium text-gray-800 sm:col-span-2">{{ $isi ?: '-' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="space-y-6">
                    {{-- Kelengkapan --}}
                    <div class="rounded-xl bg-white p-5 shadow-sm">
                        <h3 class="mb-4 font-semibold text-gray-800">Kelengkapan Data</h3>
                        <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full bg-indigo-600" style="width: {{ $kelengkapan }}%"></div>
                        </div>
                        <p class="mt-3 text-sm text-gray-500">
                            @if ($kelengkapan === 100)
                                Data Anda sudah lengkap.
                            @else
                                Belum diisi: {{ implode(', ', $belumDiisi) }}. Hubungi admin untuk melengkapinya.
                            @endif
                        </p>
                    </div>

                    {{-- Menu cepat --}}
                    <div class="rounded-xl bg-white p-5 shadow-sm">
                        <h3 class="mb-4 font-semibold text-gray-800">Menu Cepat</h3>
                        <div class="space-y-2">
                            <a href="{{ route('profile.edit') }}"
                                class="block rounded-lg bg-gray-100 px-4 py-2 text-center text-sm text-gray-700 hover:bg-gray-200">
                                Kelola Akun & Kata Sandi
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full rounded-lg border border-red-200 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
