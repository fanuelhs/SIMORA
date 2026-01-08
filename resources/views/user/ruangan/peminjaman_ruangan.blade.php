@extends('layouts.app')

@section('title', 'Formulir Peminjaman Ruangan')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-5 bg-white bg-opacity-75" style="max-width: 850px; margin:auto;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary mb-0">
                <i class="fas fa-door-open me-2"></i> Formulir Peminjaman Ruangan
            </h3>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('peminjaman_ruangan_admin') }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            @else
                <a href="{{ route('peminjaman_ruangan') }}" class="btn btn-outline-secondary rounded-pill">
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

        <form action="{{ route('peminjaman_ruangan.store') }}" method="POST" enctype="multipart/form-data">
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

                <div class="col-12" id="ruangan-container" style="display:none;">
                    <label class="form-label fw-semibold">Tipe Ruangan</label>
                    <select name="id_ruangan" id="id_ruangan" class="form-select" required>
                        <option value="">Pilih Ruangan</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold d-block mb-1">Penanggung Jawab</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipe" id="kominfo" value="Kominfo" checked>
                        <label class="form-check-label" for="kominfo">Kominfo</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipe" id="non_kominfo" value="Non-Kominfo">
                        <label class="form-check-label" for="non_kominfo">Non-Kominfo</label>
                    </div>
                </div>

                <div class="col-12" id="penanggung_jawab_kominfo">
                    <select id="penanggung_jawab_select" class="form-select select2">
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->nama_pegawai }}">{{ $pegawai->nama_pegawai }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12" id="penanggung_jawab_non_kominfo" style="display:none;">
                    <input type="text" id="penanggung_jawab_input" class="form-control" placeholder="Masukkan nama penanggung jawab">
                </div>

                <input type="hidden" name="penanggung_jawab" id="penanggung_jawab">

                <div class="col-12">
                    <label class="form-label fw-semibold">Surat Izin (PDF)</label>
                    <input type="file" name="surat_izin" id="surat_izin" class="form-control" required accept=".pdf">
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

{{-- Script tetap sama --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('input[name="tipe"]').change(function() {
        if ($(this).val() === 'Kominfo') {
            $('#penanggung_jawab_kominfo').show();
            $('#penanggung_jawab_non_kominfo').hide();
            $('#penanggung_jawab').val($('#penanggung_jawab_select').val());
        } else {
            $('#penanggung_jawab_kominfo').hide();
            $('#penanggung_jawab_non_kominfo').show();
            $('#penanggung_jawab').val($('#penanggung_jawab_input').val());
        }
    });

    $('#penanggung_jawab_select').change(function() {
        $('#penanggung_jawab').val($(this).val());
    });

    $('#penanggung_jawab_input').keyup(function() {
        $('#penanggung_jawab').val($(this).val());
    });

    $('#penanggung_jawab_select').select2({
        placeholder: 'Pilih penanggung jawab...',
        allowClear: true,
        width: '100%'
    });

    function checkAndFetchRuangans() {
        const tanggalPinjam = $('#tanggal_pinjam').val();
        const tanggalKembali = $('#tanggal_kembali').val();

        if (tanggalPinjam && tanggalKembali) {
            $('#ruangan-container').slideDown();
            $.ajax({
                url: "{{ route('ruangans.available') }}",
                method: "GET",
                data: { tanggal_pinjam: tanggalPinjam, tanggal_kembali: tanggalKembali },
                success: function(data) {
                    let options = '<option value="">Pilih Ruangan</option>';
                    if (data.length) {
                        data.forEach(r => options += `<option value="${r.id_ruangan}">${r.nama_ruangan}</option>`);
                    } else {
                        options += '<option disabled>Tidak ada ruangan tersedia</option>';
                    }
                    $('#id_ruangan').html(options);
                },
                error: () => alert('Gagal mengambil data ruangan tersedia.')
            });
        } else {
            $('#ruangan-container').slideUp();
            $('#id_ruangan').html('<option value="">Pilih Ruangan</option>');
        }
    }

    $('#tanggal_pinjam, #tanggal_kembali').on('change', checkAndFetchRuangans);
});
</script>
@endsection
