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
        Schema::create('evaluator_weights', function (Blueprint $table) {
            $table->id();
            $table->enum('target_role', ['kepala_cabang', 'kepala_divisi_cabang', 'kepala_divisi_pusat', 'karyawan_cabang', 'karyawan_pusat']);
            $table->enum('evaluator_role', ['hrd', 'kepala_cabang', 'kepala_divisi']);
            $table->decimal('weight', 5, 2); // e.g., 60.00 or 0.60, let's use 60.00
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluator_weights');
    }
};
