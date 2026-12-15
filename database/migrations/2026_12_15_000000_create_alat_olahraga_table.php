<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_olahraga', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alat');
            $table->string('kategori');
            $table->string('kondisi');
            $table->unsignedInteger('tarif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_olahraga');
    }
};