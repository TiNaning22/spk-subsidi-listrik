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
        Schema::create('hasil_perhitungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_penerima_id')->unique()->constrained('calon_penerima')->cascadeOnDelete();
            $table->float('skor_akhir_smart', 6, 2);
            $table->integer('peringkat')->nullable();
            $table->enum('status_rekomendasi', ['Layak', 'Tidak Layak'])->default('Tidak Layak');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_perhitungans');
    }
};
