@extends('layouts.app')

@section('title', 'Detail Pengembalian Peminjaman Ruangan')

@section('content')
<div class="container mt-5" style="max-width: 900px;">
    <div class="card shadow-lg border-0 rounded-4 p-4 bg-white bg-opacity-75">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0">
                <i class="fas fa-door-open me-2"></i> Detail Pengembalian Peminjaman Ruangan
            </h4>
            <a href="{{ route('pengembalian_ruangan') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <th class="fw-semibold text-dark" style="width: 250px;">Nama Pegawai</th>
                    <td>: {{ $peminjaman->pegawai->nama_pegawai }}</td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Ruangan</th>
                    <td>: {{ $peminjaman->ruangan->nama_ruangan }}</td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Dari</th>
                    <td>: {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y H:i') }}</td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Sampai</th>
                    <td>: {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y H:i') }}</td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Penanggung Jawab</th>
                    <td>: {{ $peminjaman->penanggung_jawab }}</td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Surat Izin</th>
                    <td>:
                        @if($peminjaman->surat_izin)
                            <a href="{{ asset('storage/' . $peminjaman->surat_izin) }}" target="_blank" class="text-decoration-none text-primary">Lihat Surat</a>
                        @else
                            Tidak ada
                        @endif
                    </td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Alasan</th>
                    <td>: {{ $peminjaman->tujuan_peminjaman }}</td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Status Peminjaman</th>
                    <td>:
                        <span class="badge bg-warning text-dark px-3 py-2">{{ $peminjaman->status_peminjaman }}</span>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <form action="{{ route('kembalikan_ruangan', $peminjaman->id_peminjaman_ruangan) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
                    <i class="fas fa-check me-2"></i> Dikembalikan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
