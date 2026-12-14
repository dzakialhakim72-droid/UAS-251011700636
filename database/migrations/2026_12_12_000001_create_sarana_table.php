<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sarana', function (Blueprint $table) {
            $table->id('id_sarana');
            $table->string('gambar');
            $table->string('nama_sarana');
            $table->string('jenis');
            $table->string('kondisi');
            $table->string('lokasi');
            // kolom pendukung (opsional)
            $table->unsignedInteger('jumlah')->default(1);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sarana');
    }
};
