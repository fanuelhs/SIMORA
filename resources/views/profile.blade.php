@extends('layouts.app')

@section('title', 'Profil Pegawai')

@section('styles')
<style>
    .profile-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .profile-card {
        background: #ffffff;
        border: 2px solid #dbe2f0;
        border-radius: 20px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        padding: 40px 45px;
        transition: 0.3s;
    }

    .profile-card:hover {
        border-color: #9cb3ff;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .profile-header {
        font-weight: 700;
        font-size: 1.5rem;
        color: #004aad;
        text-align: center;
        margin-bottom: 35px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
    }

    .profile-info {
        display: grid;
        grid-template-columns: 200px 10px auto;
        row-gap: 12px;
        column-gap: 10px;
    }

    .label {
        font-weight: 600;
        color: #1d2b53;
    }

    .colon {
        font-weight: bold;
    }

    .value {
        color: #333;
    }

    .btn-password {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }

    .btn-password a {
        background-color: #004aad;
        border: none;
        padding: 10px 25px;
        color: #fff;
        border-radius: 12px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-password a:hover {
        background-color: #2563eb;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .profile-card {
            padding: 30px 25px;
        }

        .profile-info {
            grid-template-columns: 1fr;
        }

        .colon {
            display: none;
        }

        .label {
            color: #004aad;
        }
    }
</style>
@endsection

@section('content')
<div class="profile-section">
    <div class="profile-container mt-5">
        <div class="profile-card">
            <div class="profile-header">Profil Pegawai</div>

            <div class="profile-info">
                <div class="label">NIP Pegawai</div>
                <div class="colon">:</div>
                <div class="value">{{ $pegawai->nip_pegawai ?? '-' }}</div>

                <div class="label">Nama</div>
                <div class="colon">:</div>
                <div class="value">{{ $pegawai->nama_pegawai }}</div>

                <div class="label">Jabatan</div>
                <div class="colon">:</div>
                <div class="value">{{ $pegawai->jabatan ?? '-' }}</div>

                <div class="label">Tanggal Lahir</div>
                <div class="colon">:</div>
                <div class="value">
                    {{ $pegawai->tanggal_lahir ? \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('d-m-Y') : '-' }}
                </div>

                <div class="label">Jenis Kelamin</div>
                <div class="colon">:</div>
                <div class="value">{{ $pegawai->jenis_kelamin ?? '-' }}</div>

                <div class="label">Email</div>
                <div class="colon">:</div>
                <div class="value">{{ $pegawai->email ?? '-' }}</div>

                <div class="label">No. Telepon</div>
                <div class="colon">:</div>
                <div class="value">{{ $pegawai->no_telepon ?? '-' }}</div>

                <div class="label">Alamat</div>
                <div class="colon">:</div>
                <div class="value">{{ $pegawai->alamat ?? '-' }}</div>
            </div>

            <div class="btn-password">
                <a href="{{ route('tampilan_sandi') }}">Ubah Kata Sandi</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000
        });
    @endif
</script>
@endsection
