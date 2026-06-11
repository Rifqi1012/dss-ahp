<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ahp_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_template_id')->constrained('kpi_templates')->onDelete('cascade');
            $table->enum('level', ['criteria', 'subcriteria']);
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('item_i_id');
            $table->unsignedBigInteger('item_j_id');
            $table->decimal('saaty_value', 5, 3);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ahp_comparisons');
    }
};
