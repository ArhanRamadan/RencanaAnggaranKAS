<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id('keg_id');
            $table->foreignId('program_id')
                ->constrained('program', 'program_id')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            $table->string('nama_keg', 200);
            $table->bigInteger('pagu_rp')->default(0);
            $table->bigInteger('sisa_pagu_rp')->default(0);
            $table->text('ket')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};