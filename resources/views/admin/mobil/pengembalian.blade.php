@extends('layouts.app')

@section('title', 'Pengembalian Peminjaman Mobil')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">
            <i class="fas fa-car me-2"></i> Pengembalian Peminjaman Mobil
        </h3>
        <a href="{{ route('peminjaman_mobil_admin') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle text-center">
                <thead class="table-primary text-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>Mobil</th>
                        <th>Dari</th>
                        <th>Sampai</th>
                        <th>Status Peminjaman</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $index => $peminjaman)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $peminjaman->pegawai->nama_pegawai ?? '-' }}</td>
                            <td class="text-start">{{ $peminjaman->mobil->merk ?? '-' }} - {{ $peminjaman->mobil->nama ?? '' }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y H:i') }}</td>
                            <td><span class="badge bg-warning text-dark px-3 py-2">{{ ucfirst($peminjaman->status_peminjaman) }}</span></td>
                            <td>
                                <a href="{{ route('detail_pengembalian_mobil', $peminjaman->id_peminjaman_mobil) }}" class="text-decoration-none">
                                    <i class="fas fa-eye text-primary"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-1"></i> Tidak ada data pengembalian.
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
.table th {
    background-color: #e9f4ff !important;
    font-weight: 600;
}
.table-hover tbody tr:hover {
    background-color: #f9fcff;
}
.badge {
    border-radius: 10px;
    font-size: 0.9rem;
}
</style>
@endpush
