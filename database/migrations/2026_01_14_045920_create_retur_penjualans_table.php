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
        Schema::create('retur_penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_retur')->unique(); 
            $table->foreignId('penjualan_id')->constrained('penjualans')->cascadeOnDelete(); 
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggans')->cascadeOnDelete(); 
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // kasir/penanggung jawab 
            $table->date('tanggal'); 
            $table->text('alasan')->nullable(); // rusak, salah barang, dll 
            $table->enum('status', ['draft','diproses','selesai'])->default('draft'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retur_penjualans');
    }
};
