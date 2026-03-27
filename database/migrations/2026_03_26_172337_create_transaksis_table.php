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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->unique();
            $table->string('nama_penyewa');
            $table->string('no_hp_penyewa')->nullable();
            $table->foreignId('iphone_id')->constrained('iphones')->cascadeOnDelete();
            $table->foreignId('sales_id')->nullable()->constrained('sales')->nullOnDelete();
            $table->decimal('harga_per_hari', 12, 2);
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->integer('lama_sewa');
            $table->decimal('total_harga', 12, 2);
            $table->decimal('komisi_persen', 5, 2)->default(0);
            $table->decimal('komisi_rp', 12, 2)->default(0);
            $table->enum('status_transaksi', ['Sedang Sewa', 'Masa Berlaku Habis', 'Selesai', 'Dibatalkan'])->default('Sedang Sewa');
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
