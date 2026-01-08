@extends('layouts.app')

@section('title', 'Peminjaman Ruangan')

@section('styles')
<style>
    /* FONT DAN WARNA UTAMA SESUAI APP */
    body {
        font-family: 'Poppins', sans-serif;
        color: #1d2b53;
    }

    /* CARD DAFTAR RUANGAN */
    .card-image {
        width: 110px;
        height: 110px;
        object-fit: contain;
        border: 2px solid #006eff;
        border-radius: 16px;
        padding: 6px;
        background-color: #fff;
        box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        transition: transform 0.3s, border-color 0.3s;
    }

    .card-image:hover {
        transform: scale(1.05);
        border-color: #004aad;
    }

    .card-title-link {
        color: #1d2b53;
        text-decoration: none;
        transition: color 0.3s;
    }

    .card-title-link:hover {
        color: #004aad;
    }

    .status-available, .status-unavailable {
        margin-top: 8px;
        padding: 6px 16px;
        border-radius: 12px;
        font-weight: 600;
        display: inline-block;
        min-width: 130px;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .status-available { background: linear-gradient(90deg, #00c853, #00e676); color: #fff; }
    .status-unavailable { background: linear-gradient(90deg, #ff5252, #ff1744); color: #fff; }

    /* CARD MENU DASHBOARD */
    .custom-app-card {
        border-radius: 16px;
        overflow: hidden;
        background-color: #fff;
        border: 1px solid #dce4f2;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .custom-app-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        border-color: #004aad;
    }

    .custom-app-img {
        width: 100%;
        height: 180px;
        object-fit: contain;
        background-color: #fff;
        padding: 15px;
    }

    .custom-app-body {
        text-align: center;
        padding: 18px 15px;
        border-top: 1px solid #e9ecef;
    }

    .custom-app-title {
        font-weight: 600;
        font-size: 1.1rem;
        margin: 0;
        color: #1d2b53;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .card-image { width: 90px; height: 90px; }
        .status-available, .status-unavailable { min-width: 110px; padding: 5px 12px; }
    }
</style>
@endsection

@section('content')
<div class="container mt-5">

    <!-- DAFTAR RUANGAN -->
    <div class="row justify-content-center g-4">
        @foreach ($ruangans as $ruangan)
            <div class="col-6 col-md-4 text-center">
                <a href="{{ route('riwayat_ruangan', $ruangan->id_ruangan) }}" class="card-title-link">
                    <img src="{{ asset('ruangan/' . $ruangan->id_ruangan . '.jpg') }}" 
                        alt="Ruangan {{ $ruangan->nama_ruangan }}" 
                        class="card-image" 
                        onerror="this.src='{{ asset('images/room.png') }}'">

                    <div class="mt-3 fw-semibold fs-6">
                        {{ $ruangan->nama_ruangan }}
                    </div>
                </a>

                <div class="status-{{ $ruangan->status_ruangan == 'Tersedia' ? 'available' : 'unavailable' }}">
                    {{ $ruangan->status_ruangan }}
                </div>
            </div>
        @endforeach
    </div>
    <br><br>

    <!-- CARD MENU DASHBOARD -->
    <div class="row justify-content-center mb-5 g-4">
        <div class="col-md-4 col-sm-6">
            <a href="{{ route('formulir_peminjaman_ruangan') }}" class="custom-app-card">
                <img src="{{ asset('Formulir.png') }}" alt="Formulir Peminjaman Ruangan" class="custom-app-img">
                <div class="custom-app-body">
                    <p class="custom-app-title">Formulir Peminjaman Ruangan</p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('riwayat_peminjaman_ruangan') }}" class="custom-app-card">
                <img src="{{ asset('Riwayat.png') }}" alt="Riwayat Peminjaman Ruangan" class="custom-app-img">
                <div class="custom-app-body">
                    <p class="custom-app-title">Riwayat Peminjaman Ruangan</p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('pengembalian_ruangan') }}" class="custom-app-card">
                <img src="{{ asset('Pengembalian.png') }}" alt="Pengembalian Ruangan" class="custom-app-img">
                <div class="custom-app-body">
                    <p class="custom-app-title">Pengembalian Ruangan</p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('pengajuan_ruangan') }}" class="custom-app-card">
                <img src="{{ asset('Pengajuan.png') }}" alt="Pengajuan Ruangan" class="custom-app-img">
                <div class="custom-app-body">
                    <p class="custom-app-title">Pengajuan Peminjaman Ruangan</p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('riwayat_pengajuan_ruangan') }}" class="custom-app-card">
                <img src="{{ asset('Riwayat Pengajuan.png') }}" alt="Riwayat Pengajuan Ruangan" class="custom-app-img">
                <div class="custom-app-body">
                    <p class="custom-app-title">Riwayat Pengajuan Peminjaman Ruangan</p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('ruangan') }}" class="custom-app-card">
                <img src="{{ asset('Ruangan.jpg') }}" alt="Daftar Ruangan" class="custom-app-img">
                <div class="custom-app-body">
                    <p class="custom-app-title">Daftar Ruangan</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
