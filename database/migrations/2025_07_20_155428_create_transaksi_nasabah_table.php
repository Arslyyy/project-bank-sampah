<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi_nasabah', function (Blueprint $table) {
            $table->id();
            $table->date("tanggal_transaksi");

            $table->foreignId('master_nasabah_id')
                ->constrained('master_nasabah')
                ->onDelete('cascade');

            $table->foreignId('master_jenis_sampah_id')
                ->constrained('master_jenis_sampah')
                ->onDelete('cascade');

            $table->foreignId('master_satuan_id')
                ->constrained('master_satuan')
                ->onDelete('restrict');

            $table->float('jumlah');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_nasabah');
    }
};