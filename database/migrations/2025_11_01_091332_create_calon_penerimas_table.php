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
        Schema::create('calon_penerimas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('periode_id')->constrained('periodes')->cascadeOnDelete();
            $table->string('nama_kepala_keluarga');
            $table->string('no_kk');
            $table->string('id_pelanggan_pln')->nullable();
            $table->text('alamat');
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('no_hp', 15)->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['pending', 'dinilai', 'final'])->default('pending');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['no_kk', 'periode_id']);
            $table->index('status');
            $table->index('user_id');
            $table->index('periode_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calon_penerimas');
    }
};
