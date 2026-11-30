<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('layanan', function (Blueprint $t) {
            $t->string('slug', 100)->nullable()->unique()->after('nama');
            $t->string('gambar', 255)->nullable();
            $t->text('deskripsi')->nullable();
        });

        // Ubah satuan dari enum('kg','pcs') menjadi string supaya bisa 'pasang', dll. (MySQL/Laragon)
        DB::statement("ALTER TABLE layanan MODIFY satuan VARCHAR(10) NOT NULL");

        Schema::table('transaksi', function (Blueprint $t) {
            $t->enum('metode', ['antar_sendiri', 'jemput'])->default('antar_sendiri');
            $t->string('alamat_jemput', 255)->nullable();
            $t->dateTime('jadwal_jemput')->nullable();
        });

        Schema::table('detail_transaksi', function (Blueprint $t) {
            $t->string('bahan', 50)->nullable();
            $t->string('keterangan', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_transaksi', function (Blueprint $t) {
            $t->dropColumn(['bahan', 'keterangan']);
        });

        Schema::table('transaksi', function (Blueprint $t) {
            $t->dropColumn(['metode', 'alamat_jemput', 'jadwal_jemput']);
        });

        DB::statement("ALTER TABLE layanan MODIFY satuan ENUM('kg','pcs') NOT NULL");

        Schema::table('layanan', function (Blueprint $t) {
            $t->dropUnique(['slug']);
            $t->dropColumn(['slug', 'gambar', 'deskripsi']);
        });
    }
};