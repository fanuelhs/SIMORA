@extends('layouts.app')

@section('title', 'Edit Mobil')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-5 bg-white bg-opacity-75" 
         style="max-width: 850px; margin:auto;">
         
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary mb-0">
                <i class="fas fa-edit me-2"></i>Edit Mobil
            </h3>
            <a href="{{ route('mobil') }}" class="btn btn-outline-secondary rounded-pill">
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

        <form action="{{ route('mobil.update', $mobil->id_mobil) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Merk Mobil</label>
                    <input type="text" name="merk" class="form-control"
                           value="{{ old('merk', $mobil->merk) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Mobil</label>
                    <input type="text" name="nama" class="form-control"
                           value="{{ old('nama', $mobil->nama) }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Plat Nomor</label>
                    <input type="text" name="plat_nomor" class="form-control"
                           value="{{ old('plat_nomor', $mobil->plat_nomor) }}" required>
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
