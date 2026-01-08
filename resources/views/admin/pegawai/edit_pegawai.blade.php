@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-5 bg-white bg-opacity-75" style="max-width: 850px; margin:auto;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary mb-0"><i class="fas fa-user-edit me-2"></i>Edit Pegawai</h3>
            <a href="{{ route('pegawai') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pegawai.update', $pegawai->nip_pegawai) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">NIP Pegawai</label>
                    <input type="text" name="nip_pegawai" value="{{ old('nip_pegawai', $pegawai->nip_pegawai) }}"
                        class="form-control" required oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Pegawai</label>
                    <input type="text" name="nama_pegawai" value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}"
                        class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}"
                        class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="user" {{ old('role', $pegawai->role) == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role', $pegawai->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $pegawai->alamat) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir) }}"
                        class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email', $pegawai->email) }}"
                        class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">No Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $pegawai->no_telepon) }}"
                        class="form-control" required oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Password (opsional)</label>
                    <input type="password" name="password" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
                    <i class="fas fa-save me-2"></i> Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-control, .form-select {
        border-radius: 10px;
        padding: 10px;
        transition: 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #006eff;
        box-shadow: 0 0 5px rgba(0,110,255,0.3);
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
