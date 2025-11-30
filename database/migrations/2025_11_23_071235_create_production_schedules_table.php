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
    Schema::create('production_schedules', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique(); // JP001
        $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
        $table->integer('target_qty');
        $table->date('start_date');
        $table->date('end_date');
        $table->string('status')->default('Terjadwal'); // Terjadwal, Sedang Berjalan, Selesai
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('production_schedules');
}
};
