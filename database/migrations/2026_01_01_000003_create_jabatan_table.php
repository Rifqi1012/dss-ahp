<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('level', ['atas', 'bawah']);
            $table->enum('scope', ['pusat', 'cabang', 'all']);
            $table->enum('role_system', ['direktur', 'hrd', 'kepala_cabang', 'kepala_divisi', 'karyawan']);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan');
    }
};
