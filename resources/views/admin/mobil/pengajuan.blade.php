@extends('layouts.app')

@section('title', 'Pengajuan Peminjaman Mobil')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">
            <i class="fas fa-car me-2"></i> Pengajuan Peminjaman Mobil
        </h3>
        <a href="{{ route('peminjaman_mobil_admin') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-3">
            <table class="table table-hover align-middle text-center">
                <thead class="table-primary text-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>Mobil</th>
                        <th>Dari</th>
                        <th>Sampai</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $index => $peminjaman)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $peminjaman->pegawai->nama_pegawai ?? '-' }}</td>
                        <td class="text-start">{{ $peminjaman->mobil->merk ?? '-' }} - {{ $peminjaman->mobil->nama ?? '' }}</td>
                        <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y H:i') }}</td>
                        <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y H:i') }}</td>
                        <td>
                            <a href="{{ route('detail_pengajuan_mobil', $peminjaman->id_peminjaman_mobil) }}" class="text-decoration-none">
                                <i class="fas fa-eye text-primary"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-info-circle me-1"></i> Tidak ada pengajuan.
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
</style>
@endpush
