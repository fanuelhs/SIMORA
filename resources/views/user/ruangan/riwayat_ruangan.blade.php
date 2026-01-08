@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Ruangan ' . $ruangan->nama_ruangan)

@section('content')
<div class="container py-5">
    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success text-center shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Tombol kembali dan judul --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary mb-0">
            <i class="fas fa-door-open me-2"></i>Riwayat Peminjaman Ruangan {{ $ruangan->nama_ruangan }}
        </h2>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('peminjaman_ruangan_admin') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        @else
            <a href="{{ route('peminjaman_ruangan') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        @endif
    </div>

    {{-- Card Riwayat --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>Dari</th>
                        <th>Sampai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatPeminjaman as $index => $peminjaman)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $peminjaman->pegawai->nama_pegawai ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted py-4">
                                <i class="fas fa-info-circle me-2"></i>Tidak ada riwayat peminjaman untuk ruangan ini.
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
        background-color: #ffffff;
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
        border-radius: 8px;
        transition: all 0.2s ease-in-out;
    }

    .btn-outline-secondary:hover {
        background-color: #6c757d;
        color: #fff;
    }
</style>
@endpush
