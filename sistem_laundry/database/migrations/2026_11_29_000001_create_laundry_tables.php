<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('customer');
            });
        }

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 100);
            $table->string('telepon', 20)->unique();
            $table->string('alamat', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->enum('satuan', ['kg', 'pcs']);
            $table->unsignedInteger('tarif');            // rupiah per kg / per pcs
            $table->unsignedSmallInteger('durasi_jam');  // lama pengerjaan
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->nullable()->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->enum('status', ['diterima', 'dicuci', 'selesai', 'diambil'])->default('diterima')->index();
            $table->unsignedBigInteger('total')->default(0);
            $table->dateTime('estimasi_selesai')->nullable();
            $table->dateTime('dibayar_pada')->nullable()->index();
            $table->dateTime('diambil_pada')->nullable();
            $table->string('catatan', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->foreignId('layanan_id')->constrained('layanan')->restrictOnDelete();
            $table->decimal('jumlah', 8, 2);   // berat (kg) atau jumlah pakaian (pcs)
            $table->unsignedInteger('tarif');  // tarif saat transaksi dibuat
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('pelanggan');
    }
};