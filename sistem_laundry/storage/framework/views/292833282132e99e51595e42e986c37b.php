<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - Laundry Sejahtera</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
            }
            .print-container {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 p-6 text-gray-800">

    <!-- Panel Kontrol & Filter (Hilang saat dicetak / simpan PDF) -->
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex flex-wrap items-end justify-between gap-4">
        <form method="GET" action="<?php echo e(route('laporan.transaksi')); ?>" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_awal" value="<?php echo e($tanggalAwal); ?>" class="border rounded-lg px-3 py-1.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" value="<?php echo e($tanggalAkhir); ?>" class="border rounded-lg px-3 py-1.5 text-sm">
            </div>
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-lg">
                Filter
            </button>
            <?php if($tanggalAwal || $tanggalAkhir): ?>
                <a href="<?php echo e(route('laporan.transaksi')); ?>" class="text-sm text-gray-500 hover:underline py-2 px-2">Reset</a>
            <?php endif; ?>
        </form>

        <div class="flex gap-2">
            <a href="<?php echo e(url()->previous()); ?>" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
                Kembali
            </a>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
                <span>Cetak / Unduh PDF</span>
            </button>
        </div>
    </div>

    <!-- Dokumen Laporan yang Akan Tercetak ke PDF -->
    <div class="print-container max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
        <!-- Kop Laporan -->
        <div class="border-b-2 border-gray-800 pb-4 mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold uppercase tracking-wide text-blue-700">Laundry Sejahtera</h1>
                <p class="text-sm text-gray-500">Laporan Rekapitulasi Transaksi & Pendapatan</p>
            </div>
            <div class="text-right text-sm text-gray-600">
                <p><strong>Tanggal Cetak:</strong> <?php echo e(now()->format('d/m/Y H:i')); ?></p>
                <p><strong>Periode:</strong> 
                    <?php echo e($tanggalAwal ? \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') : 'Semua'); ?> 
                    s/d 
                    <?php echo e($tanggalAkhir ? \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') : 'Sekarang'); ?>

                </p>
            </div>
        </div>

        <!-- Tabel Data Transaksi -->
        <table class="w-full border-collapse border border-gray-300 text-sm mb-6">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border border-gray-300 px-3 py-2 w-12 text-center">No</th>
                    <th class="border border-gray-300 px-3 py-2">Kode / ID</th>
                    <th class="border border-gray-300 px-3 py-2">Tanggal</th>
                    <th class="border border-gray-300 px-3 py-2">Pelanggan</th>
                    <th class="border border-gray-300 px-3 py-2">Status</th>
                    <th class="border border-gray-300 px-3 py-2 text-right">Total (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="border border-gray-300 px-3 py-2 text-center"><?php echo e($index + 1); ?></td>
                        <td class="border border-gray-300 px-3 py-2 font-mono"><?php echo e($item->kode_transaksi ?? 'TRX-' . $item->id); ?></td>
                        <td class="border border-gray-300 px-3 py-2"><?php echo e(\Carbon\Carbon::parse($item->created_at)->format('d/m/Y')); ?></td>
                        <td class="border border-gray-300 px-3 py-2"><?php echo e($item->nama_pelanggan ?? 'Pelanggan Umum'); ?></td>
                        <td class="border border-gray-300 px-3 py-2 capitalize"><?php echo e($item->status ?? 'Selesai'); ?></td>
                        <td class="border border-gray-300 px-3 py-2 text-right">
                            Rp <?php echo e(number_format($item->total_harga ?? 0, 0, ',', '.')); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="border border-gray-300 px-3 py-6 text-center text-gray-500">
                            Belum ada data transaksi pada periode ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="bg-gray-50 font-bold">
                    <td colspan="5" class="border border-gray-300 px-3 py-2 text-right">TOTAL PENDAPATAN</td>
                    <td class="border border-gray-300 px-3 py-2 text-right text-blue-700">
                        Rp <?php echo e(number_format($totalPendapatan, 0, ',', '.')); ?>

                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Tanda Tangan Pengesahan -->
        <div class="mt-12 flex justify-end">
            <div class="text-center w-48 text-sm">
                <p class="mb-16">Mengetahui,<br>Admin Laundry Sejahtera</p>
                <p class="font-bold border-t border-gray-800 pt-1"><?php echo e(auth()->user()->name ?? 'Administrator'); ?></p>
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\TAS_PW_DOSEN\G30SPPG\sistem_laundry\resources\views/laporan/transaksi.blade.php ENDPATH**/ ?>