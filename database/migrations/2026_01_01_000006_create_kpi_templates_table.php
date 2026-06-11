<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('periods')->onDelete('cascade');
            $table->enum('type', ['atas', 'bawah']);
            $table->foreignId('copied_from')->nullable()->constrained('kpi_templates')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['period_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_templates');
    }
};
