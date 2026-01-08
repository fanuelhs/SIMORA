<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Sistem Peminjaman')</title>

  <link rel="icon" href="{{ asset('kominfo.png') }}" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    /* 🌈 Background utama seluruh halaman */
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #d8ebff, #b7d6ff); /* biru muda lebih jelas */
      min-height: 100vh;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
      padding: 0;
    }

    /* 🚫 Hilangkan kotak putih di tengah */
    .content-wrapper {
      padding: 10px 15px;
      max-width: 1200px;
      margin: auto;
      animation: fadeInUp 0.6s ease forwards;
      opacity: 0;
      transform: translateY(10px);
      margin-bottom: 60px;
    }

    @keyframes fadeInUp {
      to { opacity: 1; transform: translateY(0); }
    }

    /* Optional: jika ingin card di dalam halaman punya bayangan ringan */
    .card {
      border-radius: 14px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
  </style>

  @yield('styles')
</head>
<body>
  <div class="d-flex flex-column min-vh-100">
    
    {{-- HEADER --}}
    @include('layouts.header')

    {{-- KONTEN UTAMA --}}
    <main class="flex-fill">
      <div class="container content-wrapper">
        @yield('content')
      </div>
    </main>

    {{-- FOOTER --}}
    @include('layouts.footer')

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
