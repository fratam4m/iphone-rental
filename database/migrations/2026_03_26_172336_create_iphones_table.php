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
        Schema::create('iphones', function (Blueprint $table) {
            $table->id();
            $table->string('nama_iphone');
            $table->string('merek');
            $table->string('warna')->nullable();
            $table->string('kapasitas')->nullable();
            $table->decimal('harga_sewa_per_hari', 12, 2);
            $table->integer('stok')->default(1);
            $table->string('foto')->nullable();
            $table->enum('status_unit', ['Tersedia', 'Disewa', 'Maintenance'])->default('Tersedia');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iphones');
    }
};
