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
        Schema::create('presensi_akademik', function (Blueprint $table) {
            $table->id();
            // hari
            $table->string('hari');

            //tanggal
            $table->date('tanggal');
            // status
            $table->enum('status', ['Hadir', 'Sakit', 'Izin', 'Alpa']);
            // foreign key to mahasiswa table
            $table->string('nim');
            $table->foreign('nim')->references('nim')->on('mahasiswa')->onDelete('cascade');
            // foreign key to matakuliah table
            $table->string('kode_mk');
            $table->foreign('kode_mk')->references('kode_mk')->on('matakuliah')->onDelete('cascade');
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
        Schema::dropIfExists('presensi_akademik');
    }
};
