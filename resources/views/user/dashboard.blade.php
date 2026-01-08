@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<style>
    .dashboard-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* ✨ Card utama - disamakan dengan admin */
    .custom-app-card {
        border-radius: 18px;
        overflow: hidden;
        background-color: #fff;
        border: 2px solid #dce4f2;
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
        border-color: #004aad;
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

    /* Jarak antar card */
    .row.g-5 {
        --bs-gutter-x: 2.5rem;
        --bs-gutter-y: 2.5rem;
    }
</style>
@endsection

@section('content')
<div class="dashboard-section">
    <div class="dashboard-container mt-5">
        <div class="row justify-content-center g-5">
            <!-- Peminjaman Mobil -->
            <div class="col-md-5 col-sm-6 dashboard-card">
                <a href="{{ route('peminjaman_mobil') }}" class="custom-app-card">
                    <img src="{{ asset('mobil/1.jpg') }}" alt="Peminjaman Mobil" class="custom-app-img">
                    <div class="custom-app-body">
                        <p class="custom-app-title">Peminjaman Mobil</p>
                    </div>
                </a>
            </div>

            <!-- Peminjaman Ruangan -->
            <div class="col-md-5 col-sm-6 dashboard-card">
                <a href="{{ route('peminjaman_ruangan') }}" class="custom-app-card">
                    <img src="{{ asset('ruangan/1.jpg') }}" alt="Peminjaman Ruangan" class="custom-app-img">
                    <div class="custom-app-body">
                        <p class="custom-app-title">Peminjaman Ruangan</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
