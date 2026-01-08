@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('styles')
<style>
    /* Card utama */
    .custom-app-card {
        border-radius: 18px;
        overflow: hidden;
        background-color: #fff;
        border: 2px solid #dce4f2; /* 👉 membuat tepi lebih jelas */
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .custom-app-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.15);
        border-color: #004aad; /* efek warna tepi saat hover */
    }

    /* Gambar di dalam card */
    .custom-app-img {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    .custom-app-body {
        text-align: center;
        padding: 18px 15px;
        border-top: 1px solid #e9ecef;
    }

    .custom-app-title {
        font-weight: 600;
        font-size: 1.1rem;
        color: #1d2b53;
        margin: 0;
    }

    /* Animasi muncul */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dashboard-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
    }

    .dashboard-card:nth-child(1) { animation-delay: 0.1s; }
    .dashboard-card:nth-child(2) { animation-delay: 0.2s; }
    .dashboard-card:nth-child(3) { animation-delay: 0.3s; }
</style>
@endsection

@section('content')
<div class="dashboard-section">
    <div class="container mt-5">
        <div class="row justify-content-center g-4">

            <!-- Peminjaman Mobil -->
            <div class="col-md-4 col-sm-6 dashboard-card">
                <a href="{{ route('peminjaman_mobil_admin') }}" class="custom-app-card">
                    <img src="{{ asset('mobil/1.jpg') }}" alt="Peminjaman Mobil" class="custom-app-img">
                    <div class="custom-app-body">
                        <p class="custom-app-title">Peminjaman Mobil</p>
                    </div>
                </a>
            </div>

            <!-- Peminjaman Ruangan -->
            <div class="col-md-4 col-sm-6 dashboard-card">
                <a href="{{ route('peminjaman_ruangan_admin') }}" class="custom-app-card">
                    <img src="{{ asset('ruangan/1.jpg') }}" alt="Peminjaman Ruangan" class="custom-app-img">
                    <div class="custom-app-body">
                        <p class="custom-app-title">Peminjaman Ruangan</p>
                    </div>
                </a>
            </div>

            <!-- Pegawai -->
            <div class="col-md-4 col-sm-6 dashboard-card">
                <a href="{{ route('pegawai') }}" class="custom-app-card">
                    <img src="{{ asset('Pegawai.jpg') }}" alt="Pegawai" class="custom-app-img" style="object-position: top;">
                    <div class="custom-app-body">
                        <p class="custom-app-title">Pegawai</p>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
