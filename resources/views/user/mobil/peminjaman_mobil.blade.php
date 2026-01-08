@extends('layouts.app')

@section('title', 'Formulir Peminjaman Mobil')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-5 bg-white bg-opacity-75" style="max-width: 850px; margin:auto;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary mb-0">
                <i class="fas fa-car-side me-2"></i> Formulir Peminjaman Mobil
            </h3>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('peminjaman_mobil_admin') }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            @else
                <a href="{{ route('peminjaman_mobil') }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            @endif
        </div>

        @if ($errors->has('error'))
            <div class="alert alert-danger">{{ $errors->first('error') }}</div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('peminjaman_mobil.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Dari</label>
                    <input type="datetime-local" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Sampai</label>
                    <input type="datetime-local" name="tanggal_kembali" id="tanggal_kembali" class="form-control" required>
                </div>

                <div class="col-12" id="mobil-container" style="display:none;">
                    <label class="form-label fw-semibold">Tipe Mobil</label>
                    <select name="id_mobil" id="id_mobil" class="form-select" required>
                        <option value="">Pilih Mobil</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Lokasi Tujuan</label>
                    <input type="text" name="lokasi_tujuan" id="lokasi_tujuan" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jenis Perjalanan</label>
                    <select name="jenis_perjalanan" id="jenis_perjalanan" class="form-select" required>
                        <option value="Dalam Kota">Dalam Kota</option>
                        <option value="Luar Kota">Luar Kota</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Penanggung Jawab</label>
                    <select name="penanggung_jawab" id="penanggung_jawab" class="form-select" required>
                        <option value="">Pilih Penanggung Jawab</option>
                        @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->nip_pegawai }}">{{ $pegawai->nama_pegawai }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Alasan Peminjaman</label>
                    <textarea name="tujuan_peminjaman" id="tujuan_peminjaman" class="form-control" rows="3" required></textarea>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
                    <i class="fas fa-paper-plane me-2"></i> Kirim
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Script --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Select2 custom matcher
    function matchCustom(params, data) {
        if ($.trim(params.term) === '') return data;
        if (typeof data.text === 'undefined') return null;
        if (data.text.toLowerCase().includes(params.term.toLowerCase())) return data;
        return null;
    }

    $('#penanggung_jawab').select2({
        placeholder: 'Cari penanggung jawab...',
        allowClear: true,
        width: '100%',
        matcher: matchCustom
    });

    function checkAndFetchMobils() {
        const tanggalPinjam = $('#tanggal_pinjam').val();
        const tanggalKembali = $('#tanggal_kembali').val();

        if (tanggalPinjam && tanggalKembali) {
            $('#mobil-container').slideDown();
            $.ajax({
                url: "{{ route('mobils.available') }}",
                method: "GET",
                data: { tanggal_pinjam: tanggalPinjam, tanggal_kembali: tanggalKembali },
                success: function(data) {
                    let options = '<option value="">Pilih Mobil</option>';
                    if (data.length) {
                        data.forEach(mobil => options += `<option value="${mobil.id_mobil}">${mobil.merk} - ${mobil.nama}</option>`);
                    } else {
                        options += '<option disabled>Tidak ada mobil tersedia</option>';
                    }
                    $('#id_mobil').html(options);
                },
                error: () => alert('Gagal mengambil data mobil tersedia.')
            });
        } else {
            $('#mobil-container').slideUp();
            $('#id_mobil').html('<option value="">Pilih Mobil</option>');
        }
    }

    $('#tanggal_pinjam, #tanggal_kembali').on('change', checkAndFetchMobils);
});
</script>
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
