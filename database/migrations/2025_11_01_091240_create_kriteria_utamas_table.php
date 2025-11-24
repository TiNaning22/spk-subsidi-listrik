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
        Schema::create('kriteria_utamas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('periode_id')
                ->constrained('periodes')
                ->cascadeOnDelete();

            $table->string('kode_kriteria', 10);
            $table->string('nama_kriteria');
            $table->float('bobot_global', 5, 2)->comment('Contoh: 0.35 (35%)');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Unique kombinasi kode + periode
            $table->unique(['kode_kriteria', 'periode_id']);

            // Index tambahan
            $table->index(['periode_id', 'is_active']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriteria_utamas');
    }
};
