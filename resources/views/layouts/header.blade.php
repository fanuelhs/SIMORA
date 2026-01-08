<!-- layouts/header.blade.php -->
<nav class="navbar navbar-expand-lg shadow-sm" style="background: linear-gradient(90deg, #004aad, #006eff); z-index: 999;">
  <div class="container">
    <div class="navbar-brand d-flex align-items-center text-white fw-bold">
      <img src="{{ asset('kominfo.png') }}" 
           alt="Logo Kominfo" 
           class="me-2" 
           style="height:55px; width:55px; border-radius:12px; background:#fff; padding:4px; box-shadow:0 3px 6px rgba(0,0,0,0.15);">
      <div style="line-height:1.2;">
        <div>Dinas Komunikasi dan Informatika</div>
        <div style="font-size:0.95rem;">Kabupaten Jombang</div>
      </div>
    </div>

    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <i class="fas fa-bars"></i>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold mx-2 hover-link" href="{{ route('beranda') }}">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold mx-2 hover-link" href="{{ route('profile') }}">Profil</a>
        </li>
        <li class="nav-item ms-2">
          <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
            @csrf
            <button id="btn-logout-header" 
                    type="submit" 
                    class="btn btn-light btn-sm px-3 fw-semibold rounded-pill shadow-sm">
              <i class="fas fa-sign-out-alt me-1"></i> Keluar
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
  /* Efek hover untuk link navbar */
  .hover-link {
    position: relative;
    transition: color 0.3s ease;
  }

  .hover-link::after {
    content: "";
    position: absolute;
    bottom: 2px;
    left: 0;
    width: 0%;
    height: 2px;
    background: #fff;
    transition: width 0.3s ease;
  }

  .hover-link:hover {
    color: #dfe9ff !important;
  }

  .hover-link:hover::after {
    width: 100%;
  }

  /* 🔒 Kunci tombol logout agar tidak berubah di halaman lain */
  #btn-logout-header {
    background: #ffffff !important;
    color: #004aad !important;
    font-weight: 600 !important;
    border: none !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15) !important;
    border-radius: 50px !important;
    transition: all 0.3s ease;
    position: relative;
    z-index: 9999;
  }

  #btn-logout-header:hover {
    background: #e6ecff !important;
    color: #003080 !important;
  }

  /* Pastikan tombol header tidak tertutup atau terdorong konten */
  nav.navbar {
    position: relative;
    z-index: 9999;
  }
</style>
