<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bidang', function (Blueprint $table) {
            $table->id('bidang_id');
            $table->string('nama_bidang', 150);
            $table->string('lokasi', 100)->nullable();
            $table->bigInteger('pagu_rp')->default(0);
            $table->bigInteger('sisa_pagu_rp')->default(0);
            $table->text('ket')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bidang');
    }
};