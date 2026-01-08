@extends('layouts.app')

@section('title', 'Detail Pengajuan Peminjaman Mobil')

@section('content')
<div class="container mt-5" style="max-width: 900px;">
    <div class="card shadow-lg border-0 rounded-4 p-4 bg-white bg-opacity-75">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0">
                <i class="fas fa-car-side me-2"></i> Detail Pengajuan Mobil
            </h4>
            <a href="{{ route('pengajuan_mobil') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <!-- Form Approve -->
        <form action="{{ route('approve_pengajuan_mobil', $peminjaman->id_peminjaman_mobil) }}" method="POST">
            @csrf
            @method('PUT')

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

                    @if($peminjaman->jenis_perjalanan == 'Dalam Kota')
                    <tr>
                        <th class="fw-semibold text-dark">Subsidi BBM</th>
                        <td>
                            :
                            <input type="checkbox" name="subsidi_bbm" id="subsidi_bbm" value="Ya"
                                {{ $peminjaman->subsidi_bbm == 'Ya' ? 'checked' : '' }}>
                            <label for="subsidi_bbm" style="margin-left: 5px;">Mendapatkan Subsidi BBM</label>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>

            <!-- Tombol Aksi -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success rounded-pill px-5 py-2 shadow-sm me-2">
                    <i class="fas fa-check me-2"></i> Terima
                </button>
                <button type="button" class="btn btn-danger rounded-pill px-5 py-2 shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="fas fa-times me-2"></i> Tolak
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

<!-- Modal Tolak -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('reject_pengajuan_mobil', $peminjaman->id_peminjaman_mobil) }}" method="POST">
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

/* ✨ Disamakan dengan detail pengembalian */
.card {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 14px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}
</style>
@endpush
