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
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')
                  ->constrained('periodes')
                  ->cascadeOnDelete();
            $table->foreignId('calon_penerima_id')
                  ->constrained('calon_penerimas')
                  ->cascadeOnDelete();
            $table->foreignId('sub_kriteria_id')
                  ->constrained('sub_kriterias')
                  ->cascadeOnDelete();
            $table->foreignId('parameter_nilai_id')
                  ->constrained('parameter_nilais')
                  ->cascadeOnDelete();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->decimal('nilai_normalisasi', 5, 4)->nullable()->comment('Nilai hasil normalisasi');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['periode_id', 'calon_penerima_id']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
