<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lapangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lapangan', 100);
            $table->string('jenis_olahraga', 50);
            $table->string('jenis_permukaan', 50);
            $table->decimal('panjang', 6, 2); // meter
            $table->decimal('lebar', 6, 2);   // meter
            $table->string('status', 30)->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};