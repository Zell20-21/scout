<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kwarrans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kwarran', 20)->unique();
            $table->string('nama', 100);
            $table->string('wilayah', 50); // Wilayah 1, Wilayah 2, etc.
            $table->string('ketua', 150)->nullable();
            $table->string('alamat_kantor')->nullable();
            $table->string('telepon', 50)->nullable();
            $table->integer('jumlah_gudep')->default(0);
            $table->integer('siaga')->default(0);
            $table->integer('penggalang')->default(0);
            $table->integer('penegak')->default(0);
            $table->integer('pandega')->default(0);
            $table->integer('total_anggota')->default(0);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('status', 20)->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kwarrans');
    }
};
