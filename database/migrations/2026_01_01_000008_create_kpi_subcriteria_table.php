<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_subcriteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_criteria_id')->constrained('kpi_criteria')->onDelete('cascade');
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->decimal('ahp_weight', 10, 6)->nullable();
            $table->tinyInteger('order_number')->default(1);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_subcriteria');
    }
};
