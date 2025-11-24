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
        Schema::create('parameter_nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')
                ->constrained('periodes')
                ->cascadeOnDelete();
            $table->foreignId('sub_kriteria_id')
                ->constrained('sub_kriterias')
                ->cascadeOnDelete();
            $table->string('deskripsi');
            $table->unsignedTinyInteger('nilai_mentah');
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['sub_kriteria_id', 'urutan']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameter_nilais');
    }
};
