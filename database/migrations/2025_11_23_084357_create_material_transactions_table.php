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
        Schema::create('material_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('reference_no'); // No Surat Jalan / No Pengeluaran
            $table->enum('type', ['in', 'out']); // in = Masuk, out = Keluar
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            // Untuk barang masuk butuh supplier, barang keluar nullable
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null'); 
            $table->integer('amount'); // Jumlah barang
            $table->string('description')->nullable(); // Tujuan / Keperluan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_transactions');
    }
};
