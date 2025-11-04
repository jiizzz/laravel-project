<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAktivitasTable extends Migration
{
    public function up()
    {
        Schema::create('aktivitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_aktivitas');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal');
            $table->string('status')->default('belum selesai'); // atau pakai boolean
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('aktivitas');
    }
}