@extends('layouts.app')

@section('title', 'Daftar Pegawai')

@section('content')
<div class="container-fluid mt-5">
    @if(session('success'))
        <div class="alert alert-success text-center shadow-sm rounded-pill">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-lg border-0 rounded-4 p-4 bg-white bg-opacity-75 mx-auto" 
         style="max-width: 98%; overflow-x: auto;">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h3 class="fw-bold text-primary mb-2 mb-md-0">
                <i class="fas fa-users me-2"></i> Daftar Pegawai
            </h3>
            <a href="{{ route('pegawai.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fas fa-plus me-2"></i> Tambah Pegawai
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle pegawai-table text-center" style="min-width: 1200px; table-layout: fixed;">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" style="width:60px;">No</th>
                        <th class="text-center" style="width:280px;">Nama Pegawai</th>
                        <th class="text-center" style="width:280px;">Jabatan</th>
                        <th class="text-center" style="width:300px;">Email</th>
                        <th class="text-center" style="width:150px;">No Telepon</th>
                        <th class="text-center" style="width:150px;">Tanggal Lahir</th>
                        <th class="text-center" style="width:150px;">Jenis Kelamin</th>
                        <th class="text-center" style="width:100px;">Role</th>
                        <th class="text-center" style="width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawais as $index => $pegawai)
                        <tr>
                            <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                            <td class="text-start ellipsis-3">{{ $pegawai->nama_pegawai }}</td>
                            <td class="text-start ellipsis-3">{{ $pegawai->jabatan }}</td>
                            <td class="text-start">{{ $pegawai->email }}</td>
                            <td class="text-center">{{ $pegawai->no_telepon }}</td>
                            <td class="text-center">{{ $pegawai->tanggal_lahir ? \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('d-m-Y') : '-' }}</td>
                            <td class="text-center">{{ $pegawai->jenis_kelamin }}</td>
                            <td class="text-center">{{ ucfirst($pegawai->role) }}</td>
                            <td class="text-center">
                                <a href="{{ route('pegawai.edit', $pegawai->nip_pegawai) }}" 
                                   class="btn btn-warning btn-sm rounded-circle me-1 shadow-sm" 
                                   title="Edit Pegawai">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('pegawai.destroy', $pegawai->nip_pegawai) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger btn-sm rounded-circle shadow-sm" 
                                            onclick="return confirm('Yakin ingin menghapus pegawai ini?')"
                                            title="Hapus Pegawai">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                Tidak ada data pegawai.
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
        width: 100%;
    }
    .pegawai-table thead th {
        background: linear-gradient(90deg, #006eff, #004aad);
        color: white;
        font-weight: 600;
        vertical-align: middle;
        white-space: nowrap; /* header tetap satu baris */
    }
    .pegawai-table tbody tr:hover {
        background-color: #f0f7ff;
    }
    .btn-primary {
        background: linear-gradient(90deg, #006eff, #004aad);
        border: none;
    }
    .btn-primary:hover {
        background: linear-gradient(90deg, #0052cc, #003c99);
    }
    .table td, .table th {
        padding: 12px;
        vertical-align: middle;
    }
    .ellipsis-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: normal;
    }
    @media (max-width: 768px) {
        .card {
            padding: 1rem;
        }
        .table {
            font-size: 0.9rem;
        }
    }
</style>
@endpush
