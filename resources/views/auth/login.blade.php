<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - SIMORA KOMINFO</title>
  <link rel="icon" href="{{ asset('kominfo.png') }}" type="image/x-icon">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #00bfff, #0072ff);
      padding: 40px 20px;
      box-sizing: border-box;
    }

    .login-container {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      width: 400px;
      padding: 50px 40px 40px 40px;
      text-align: center;
      animation: fadeInUp 0.8s ease forwards;
      opacity: 0;
      transform: translateY(20px);
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .logo {
      width: 85px;
      margin-bottom: 15px;
    }

    h2 {
      margin: 10px 0;
      font-weight: 700;
      color: #333;
    }

    p.subtitle {
      color: #777;
      font-size: 14px;
      margin-bottom: 25px;
    }

    h4 {
      color: #444;
      margin-bottom: 5px;
    }

    .input-group {
      position: relative;
      margin-bottom: 18px;
    }

    .input-group input {
      width: 100%;
      padding: 12px 45px 12px 15px;
      border: 1.5px solid #ccc;
      border-radius: 10px;
      font-size: 14px;
      outline: none;
      transition: all 0.2s ease;
      background: #f9f9f9;
    }

    .input-group input:focus {
      border-color: #0072ff;
      background: #fff;
      box-shadow: 0 0 6px rgba(0,114,255,0.25);
    }

    .input-group .icon {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
      cursor: pointer;
    }

    button {
      width: 100%;
      background: linear-gradient(90deg, #0072ff, #00c6ff);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 10px;
      font-weight: 600;
      font-size: 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 5px;
    }

    button:hover {
      background: linear-gradient(90deg, #005fcc, #00aaff);
      transform: scale(1.02);
    }

    .alert {
      background: #ffe6e6;
      color: #d93025;
      padding: 8px;
      border-radius: 6px;
      margin-bottom: 15px;
      font-size: 13px;
    }

    .footer-text {
      font-size: 12px;
      color: #888;
      margin-top: 30px;
    }

    @media (max-width: 450px) {
      .login-container {
        width: 100%;
        padding: 40px 25px;
      }
    }
  </style>
</head>
<body>

  <div class="login-container">
    <img src="{{ asset('kominfo.png') }}" alt="Logo Kominfo" class="logo">
    <h2>SIMORA KOMINFO</h2>
    <p class="subtitle">Sistem Peminjaman Mobil dan Ruangan</p>

    <h4>Selamat Datang!</h4>

    <p style="font-weight:600; color:#444;">LOGIN</p>

    @if ($errors->any())
      <div class="alert">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
      @csrf
      <div class="input-group">
        <input type="text" name="nip_pegawai" placeholder="NIP" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        <i class="fas fa-id-card icon"></i>
      </div>

      <div class="input-group">
        <input type="password" id="password" name="password" placeholder="Sandi" required>
        <i class="fas fa-eye icon" id="togglePassword"></i>
      </div>

      <button type="submit">Login</button>
    </form>

    <p class="footer-text">© 2025 KOMINFO – Semua Hak Dilindungi</p>
  </div>

  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
      const type = passwordInput.type === 'password' ? 'text' : 'password';
      passwordInput.type = type;
      togglePassword.classList.toggle('fa-eye-slash');
    });
  </script>

</body>
</html>
