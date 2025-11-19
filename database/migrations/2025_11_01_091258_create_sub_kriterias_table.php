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
        Schema::create('sub_kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_utama_id')
                    ->constrained('kriteria_utamas')
                    ->cascadeOnDelete();
            $table->string('kode_sub_kriteria', 15)->unique();
            $table->string('nama_sub_kriteria', 100);
            $table->float('bobot_lokal', 5, 2);
            $table->enum('tipe', ['benefit', 'cost'])->default('benefit');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_kriterias');
    }
};
