@extends('layouts.app')

@section('title', 'Detail Pengajuan Peminjaman Ruangan')

@section('content')
<div class="container mt-5" style="max-width: 900px;">
    <div class="card shadow-lg border-0 rounded-4 p-4 bg-white bg-opacity-75">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0">
                <i class="fas fa-door-open me-2"></i> Detail Pengajuan Ruangan
            </h4>
            <a href="{{ route('pengajuan_ruangan') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <!-- Tabel Detail -->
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
                            <a href="{{ asset('storage/' . $peminjaman->surat_izin) }}" 
                               target="_blank" 
                               class="text-decoration-none text-primary fw-semibold">
                               Lihat Surat
                            </a>
                        @else
                            Tidak ada
                        @endif
                    </td>
                </tr>
                <tr>
                    <th class="fw-semibold text-dark">Alasan</th>
                    <td>: {{ $peminjaman->tujuan_peminjaman }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Tombol Aksi -->
        <div class="text-center mt-4">
            <!-- Terima -->
            <form action="{{ route('approve_pengajuan_ruangan', $peminjaman->id_peminjaman_ruangan) }}" 
                  method="POST" class="d-inline-block me-2">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success rounded-pill px-5 py-2 shadow-sm">
                    <i class="fas fa-check me-2"></i> Terima
                </button>
            </form>

            <!-- Tolak -->
            <button type="button" class="btn btn-danger rounded-pill px-5 py-2 shadow-sm" 
                    data-bs-toggle="modal" data-bs-target="#rejectModal">
                <i class="fas fa-times me-2"></i> Tolak
            </button>
        </div>
    </div>
</div>
@endsection

<!-- Modal Tolak -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('reject_pengajuan_ruangan', $peminjaman->id_peminjaman_ruangan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Alasan Penolakan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <textarea name="alasan" class="form-control" rows="4" required></textarea>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Tolak Pengajuan</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
.table th, .table td {
    padding: 8px 0;
    vertical-align: middle;
    font-size: 1rem;
}
.btn-success {
    background: linear-gradient(90deg, #28a745, #1c7c31);
    border: none;
}
.btn-success:hover {
    background: linear-gradient(90deg, #1e7e34, #14521c);
}
.btn-danger {
    background: linear-gradient(90deg, #dc3545, #a71d2a);
    border: none;
}
.btn-danger:hover {
    background: linear-gradient(90deg, #b02a37, #7a131e);
}

/* ✨ Disamakan dengan detail pengembalian & pengajuan mobil */
.card {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 14px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}
</style>
@endpush
