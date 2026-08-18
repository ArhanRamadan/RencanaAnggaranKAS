<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uraian_belanja', function (Blueprint $table) {
            $table->id('belanja_id');
            $table->foreignId('sub_keg_id')
                ->constrained('sub_kegiatan', 'sub_keg_id')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            $table->string('nama_belanja', 255);
            $table->string('lokasi', 100)->nullable();
            $table->bigInteger('pagu_rp')->default(0);
            $table->string('jenis_belanja', 50)->nullable();
            $table->string('metode_pengadaan', 100)->nullable();
            $table->string('rencana_pelaksanaan', 150)->nullable();
            $table->bigInteger('sisa_pagu_rp')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uraian_belanja');
    }
};