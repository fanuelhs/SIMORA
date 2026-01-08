<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('peminjaman_ruangan', function (Blueprint $table) {
            $table->id('id_peminjaman_ruangan')->primary();
            $table->string('nip_pegawai');
            $table->unsignedBigInteger('id_ruangan');
            $table->text('tujuan_peminjaman')->nullable();
            $table->string('disetujui_oleh')->nullable();
            $table->string('penanggung_jawab')->nullable(); // Kolom penanggung jawab (sama dengan disetujui_oleh)
            $table->dateTime('tanggal_pinjam'); // Menggunakan dateTime untuk tanggal dan waktu
            $table->dateTime('tanggal_kembali')->nullable(); // Menggunakan dateTime untuk tanggal dan waktu
            $table->enum('status_peminjaman', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam');
            $table->enum('status_persetujuan', ['Disetujui', 'Ditolak', 'Menunggu'])->default('Menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->string('surat_izin')->nullable(); // Kolom untuk menyimpan file PDF (path atau nama file)
            $table->timestamps();

            // Definisi Foreign Key
            $table->foreign('nip_pegawai')->references('nip_pegawai')->on('pegawai')->onDelete('cascade');
            $table->foreign('id_ruangan')->references('id_ruangan')->on('ruangan')->onDelete('cascade');
            $table->foreign('disetujui_oleh')->references('nip_pegawai')->on('pegawai')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman_ruangan');
    }
};
