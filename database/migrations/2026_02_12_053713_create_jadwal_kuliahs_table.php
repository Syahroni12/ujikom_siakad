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
        Schema::create('jadwal_akademik', function (Blueprint $table) {
            $table->id();
            // foreign key to matakuliah table

            // kolom hari
            $table->string('hari');
            // jam mulai
            $table->time('jam_mulai');
            // jam selesai
            $table->time('jam_selesai');
            $table->string('kode_mk');
            $table->foreign('kode_mk')->references('kode_mk')->on('matakuliah')->onDelete('cascade');
            // foreign key to ruangan table
            $table->unsignedBigInteger('id_ruang');
            $table->foreign('id_ruang')->references('id_ruang')->on('ruangan')->onDelete('cascade');
            // foreign key to pengampu table
            $table->unsignedBigInteger('id_gol');
            $table->foreign('id_gol')->references('id_gol')->on('golongan')->onDelete('cascade');

            // foreign key to dosen table
            $table->string('nip');
            $table->foreign('nip')->references('nip')->on('dosen')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_akademik');
    }
};
