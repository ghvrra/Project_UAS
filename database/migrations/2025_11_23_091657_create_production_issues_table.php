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
    Schema::create('production_issues', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->string('issue_type'); // Mesin Rusak, Bahan Kurang, dll
        $table->text('description');
        $table->enum('priority', ['Rendah', 'Sedang', 'Tinggi']);
        $table->string('status')->default('Pending'); // Pending, Diproses, Selesai
        $table->foreignId('user_id')->constrained('users'); // Siapa yang lapor
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('production_issues');
}
};
