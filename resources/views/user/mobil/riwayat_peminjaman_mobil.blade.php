@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Mobil')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2500
        });
    @endif
</script>
@endpush

@section('content')
<div class="container mt-5">
    @stack('scripts')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary mb-0">
            <i class="fas fa-car me-2"></i>Riwayat Peminjaman Mobil
        </h2>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('peminjaman_mobil_admin') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        @else
            <a href="{{ route('peminjaman_mobil') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle text-center">
                <thead class="table-primary text-dark">
                    <tr>
                        <th>No</th>
                        <th>Mobil</th>
                        <th>Dari</th>
                        <th>Sampai</th>
                        <th>Status</th>
                        <th>Subsidi BBM</th>
                        <th>Penyetuju</th>
                        <th>Alasan Ditolak</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mobils as $index => $peminjaman)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $peminjaman->mobil->merk }} - {{ $peminjaman->mobil->nama }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y H:i') }}</td>
                            <td>
                                @php
                                    $status = strtolower(trim($peminjaman->status_persetujuan ?? ''));
                                @endphp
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
                            <td>{{ $peminjaman->alasan_penolakan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-2"></i>Belum ada riwayat peminjaman.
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
    .card {
        border-radius: 10px;
        border: none;
    }

    .table th {
        background-color: #e9f4ff !important;
        font-weight: 600;
    }

    .table-hover tbody tr:hover {
        background-color: #f9fcff;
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
