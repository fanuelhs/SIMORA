@extends('layouts.app')

@section('title', 'Pengajuan Peminjaman Mobil')

@section('content')
<div class="container py-5">

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success text-center shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Header Judul dan Tombol --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary mb-0">
            <i class="fas fa-car me-2"></i>Pengajuan Peminjaman Mobil
        </h2>
        <a href="{{ route('peminjaman_mobil_admin') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Tabel Pengajuan --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-primary text-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>Mobil</th>
                        <th>Dari</th>
                        <th>Sampai</th>
                        <th>Status</th>
                        <th>Subsidi BBM</th>
                        <th>Penyetuju</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $index => $peminjaman)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $peminjaman->pegawai->nama_pegawai ?? '-' }}</td>
                            <td>{{ $peminjaman->mobil->merk ?? '-' }} - {{ $peminjaman->mobil->nama ?? '' }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y H:i') }}</td>
                            <td>
                                @php $status = strtolower(trim($peminjaman->status_persetujuan ?? '')); @endphp
                                @if($status === 'ditolak')
                                    <span class="badge bg-danger px-3 py-2">{{ ucfirst($status) }}</span>
                                @elseif($status === 'disetujui')
                                    <span class="badge bg-success px-3 py-2">{{ ucfirst($status) }}</span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2">{{ ucfirst($status) ?: 'Menunggu' }}</span>
                                @endif
                            </td>
                            <td>{{ $peminjaman->subsidi_bbm ?? '-' }}</td>
                            <td>{{ $peminjaman->disetujuiOleh->nama_pegawai ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-muted py-4">
                                <i class="fas fa-info-circle me-2"></i>Tidak ada pengajuan peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #d8ebff, #b7d6ff);
    }

    .card {
        background-color: #fff;
        border-radius: 12px;
    }

    .table th {
        background-color: #e8f3ff !important;
        color: #003366;
        font-weight: 600;
    }

    .table-hover tbody tr:hover {
        background-color: #f3f8ff;
        transition: background-color 0.2s ease-in-out;
    }

    .btn-outline-secondary {
        border-radius: 50px;
        transition: all 0.2s ease-in-out;
    }

    .btn-outline-secondary:hover {
        background-color: #6c757d;
        color: #fff;
    }
</style>
@endpush
