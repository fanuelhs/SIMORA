@extends('layouts.app')

@section('title', 'Ubah Kata Sandi')

@section('styles')
<style>
    body {
        background-color: #f5f8fa;
    }

    .password-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 160px); /* tinggi viewport dikurangi header+footer */
    }

    .password-card {
        background: #fff;
        padding: 40px 30px;
        border-radius: 16px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 480px;
        transition: all 0.3s ease;
    }

    .password-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .password-card h2 {
        font-weight: 700;
        text-align: center;
        color: #1a2b5c;
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 12px;
    }

    .input-group-text {
        border-radius: 0 10px 10px 0;
        background-color: #f1f1f1;
    }

    .btn-submit {
        width: 100%;
        background-color: #007bff;
        border: none;
        color: white;
        padding: 12px;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background-color: #0056b3;
        transform: scale(1.02);
    }

    .alert {
        border-radius: 10px;
        padding: 12px 15px;
        text-align: center;
    }
</style>
@endsection

@section('content')
<div class="container password-wrapper mt-5">
    <div class="password-card">
        <h2>Ubah Kata Sandi</h2>

        {{-- Notifikasi Sukses --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-times-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Form Ubah Kata Sandi --}}
        <form action="{{ route('ubah_kata_sandi') }}" method="POST">
            @csrf

            {{-- Password Baru --}}
            <div class="mb-4">
                <label for="password" class="form-label">Password Baru</label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" placeholder="Masukkan password baru" required>
                    <span class="input-group-text" onclick="togglePassword('password', this)" style="cursor: pointer;">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                           id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi password baru" required>
                    <span class="input-group-text" onclick="togglePassword('password_confirmation', this)" style="cursor: pointer;">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                @error('password_confirmation')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script>
    function togglePassword(fieldId, el) {
        const input = document.getElementById(fieldId);
        const icon = el.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
