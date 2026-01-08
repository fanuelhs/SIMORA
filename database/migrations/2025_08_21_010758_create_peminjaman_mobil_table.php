<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('peminjaman_mobil', function (Blueprint $table) {
            $table->id('id_peminjaman_mobil');
            $table->string('nip_pegawai');
            $table->unsignedBigInteger('id_mobil');
            $table->text('tujuan_peminjaman')->nullable();
            $table->string('disetujui_oleh')->nullable();
            $table->string('penanggung_jawab')->nullable(); // Kolom penanggung jawab
            $table->dateTime('tanggal_pinjam'); // Menggunakan dateTime untuk tanggal dan waktu
            $table->dateTime('tanggal_kembali')->nullable(); // Menggunakan dateTime untuk tanggal dan waktu
            $table->enum('status_peminjaman', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam');
            $table->enum('status_persetujuan', ['Disetujui', 'Ditolak', 'Menunggu'])->default('Menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->enum('jenis_perjalanan', ['Dalam Kota', 'Luar Kota'])->nullable(); // Pilihan enum dalam kota/luar kota
            $table->enum('subsidi_bbm', ['Ya', 'Tidak'])->nullable(); // Pilihan enum mendapatkan subsidi BBM
            $table->string('lokasi_tujuan', 255)->nullable(); // Kolom lokasi tujuan dengan tipe string/varchar
            $table->timestamps();

            // Definisi Foreign Key
            $table->foreign('nip_pegawai')->references('nip_pegawai')->on('pegawai')->onDelete('cascade');
            $table->foreign('id_mobil')->references('id_mobil')->on('mobil')->onDelete('cascade');
            $table->foreign('disetujui_oleh')->references('nip_pegawai')->on('pegawai')->onDelete('set null');
            $table->foreign('penanggung_jawab')->references('nip_pegawai')->on('pegawai')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman_mobil');
    }
};

