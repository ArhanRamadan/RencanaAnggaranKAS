<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisasi', function (Blueprint $table) {
            $table->id('realisasi_id');
            $table->foreignId('belanja_id')
                ->constrained('uraian_belanja', 'belanja_id')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            $table->bigInteger('keuangan_rp')->default(0);
            $table->decimal('keuangan_persen', 5, 2)->default(0);
            $table->bigInteger('fisik_rp')->default(0);
            $table->decimal('fisik_persen', 5, 2)->default(0);
            $table->string('periode', 20)->comment('contoh: 2026-01, Triwulan I');
            $table->timestamps();

            $table->unique(['belanja_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisasi');
    }
};
