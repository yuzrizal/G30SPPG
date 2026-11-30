<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_bahan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->decimal('sisa', 10, 2)->default(0);
            $table->decimal('min', 10, 2)->default(5);
            $table->string('satuan', 30)->default('liter');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_bahan');
    }
};
