@extends('layouts.app')

@section('title', 'Detail Pengembalian Peminjaman Mobil')

@section('content')
<div class="container mt-5" style="max-width: 900px;">
    <div class="card shadow-lg border-0 rounded-4 p-4 bg-white bg-opacity-75">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0">
                <i class="fas fa-car-side me-2"></i> Detail Pengembalian Peminjaman Mobil
            </h4>
            <a href="{{ route('pengembalian_mobil') }}" class="btn btn-outline-secondary rounded-pill px-4">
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
                    <th class="fw-semibold text-dark">Mobil</th>
                    <td>: {{ $peminjaman->mobil->merk }} - {{ $peminjaman->mobil->nama }}</td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Tujuan</th>
                    <td>: {{ $peminjaman->lokasi_tujuan }}</td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Area</th>
                    <td>: {{ $peminjaman->jenis_perjalanan }}</td>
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
                    <td>: {{ $peminjaman->penanggungJawab->nama_pegawai }}</td>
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
            <form action="{{ route('kembalikan_mobil', $peminjaman->id_peminjaman_mobil) }}" method="POST">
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

@push('styles')
<style>
.table th, .table td {
    padding: 8px 0;
    vertical-align: middle;
    font-size: 1rem;
}
.badge {
    border-radius: 8px;
    font-weight: 500;
}
.btn-primary {
    background: linear-gradient(90deg, #006eff, #004aad);
    border: none;
}
.btn-primary:hover {
    background: linear-gradient(90deg, #0052cc, #003c99);
}
</style>
@endpush
