<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->onDelete('cascade');
            $table->foreignId('kpi_subcriteria_id')->constrained('kpi_subcriteria')->onDelete('cascade');
            $table->tinyInteger('score'); // antara 1 sampai 5 (can add check constraint depending on DB, handled in model validation usually)
            $table->decimal('weighted_score', 10, 6)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_details');
    }
};
