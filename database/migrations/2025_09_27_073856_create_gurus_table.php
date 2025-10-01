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
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('no_hp')->nullable();
            $table->string('mata_pelajaran')->nullable(); // ✅ samakan dengan model
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('set null'); // ✅ relasi ke kelas
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade'); // ✅ relasi ke users (akun login guru)
            $table->string('foto')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gurus');
    }
};
