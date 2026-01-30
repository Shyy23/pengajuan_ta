<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login PENTA FSI UNJANI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
    * { font-family: 'Poppins', sans-serif; }

    body {
      background: #0e1a3a;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-wrapper {
      display: flex;
      width: 900px;
      height: 520px;
      background: #fff;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
      animation: fadeInUp 0.9s ease both;
    }

    /* === LEFT SIDE === */
    .login-left {
      flex: 1;
      background: linear-gradient(135deg, #122957, #1e3a73, #284b9c);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: flex-start;
      padding: 50px;
      position: relative;
    }

    .app-brand {
      display: flex;
      align-items: center;
      position: absolute;
      top: 25px;
      left: 25px;
    }

    .app-brand img {
      width: 48px;
      height: 48px;
      margin-right: 10px;
      opacity: 0.95;
    }

    .app-brand h3 {
      font-weight: 700;
      font-size: 1.1rem;
      color: #fff;
      margin: 0;
      letter-spacing: 0.5px;
    }

    .welcome-section {
      margin-top: 140px; /* ini biar teks turun sedikit dari logo */
    }

    .welcome-section h2 {
      font-weight: 700;
      font-size: 2.4rem;
      margin-bottom: 15px;
    }

    .welcome-section p {
      font-size: 0.95rem;
      opacity: 0.9;
      max-width: 280px;
      line-height: 1.5;
    }

    /* === RIGHT SIDE === */
    .login-right {
      flex: 1;
      background: #ffffff;
      padding: 60px 70px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .login-right h4 {
      font-weight: 700;
      color: #1e3a73;
      margin-bottom: 30px;
      text-align: center;
    }

    .form-control {
      border-radius: 10px;
      height: 45px;
      border: 1.4px solid #d3d9f0;
      padding-right: 40px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #4b74ff;
      box-shadow: 0 0 0 0.2rem rgba(75,116,255,0.15);
    }

    .password-wrapper {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #666;
      cursor: pointer;
      font-size: 1.1rem;
    }

    .btn-login {
      background: linear-gradient(135deg, #1e3a73, #3a5bff);
      border: none;
      border-radius: 10px;
      height: 45px;
      color: #fff;
      font-weight: 600;
      transition: all 0.3s ease;
      margin-top: 5px;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 16px rgba(58,91,255,0.35);
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(25px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      .login-wrapper {
        flex-direction: column;
        width: 90%;
        height: auto;
      }
      .login-left, .login-right {
        width: 100%;
        padding: 40px 30px;
        text-align: center;
        align-items: center;
      }
      .login-left p { max-width: 100%; }
      .app-brand {
        position: relative;
        justify-content: center;
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-left">
      <div class="app-brand">
        <img src="{{ asset('images/fsi.png') }}" alt="Logo FSI">
        <h3>PENTA (FSI-Unjani)</h3>
      </div>

      <div class="welcome-section">
        <h2>Hello,<br>Welcome!</h2>
        <p>Masuk untuk mengajukan dan memantau proses Tugas Akhir kamu dengan mudah dan cepat.</p>
      </div>
    </div>

    <div class="login-right">
      <h4>Login Pengajuan TA</h4>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <form action="{{ route('login.process') }}" method="POST">
        @csrf
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email address" required>
        </div>

        <div class="mb-3 password-wrapper">
          <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
          <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
        </div>

        <button type="submit" class="btn btn-login w-100">Login</button>
      </form>
    </div>
  </div>

  <script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");
    togglePassword.addEventListener("click", function () {
      const type = password.getAttribute("type") === "password" ? "text" : "password";
      password.setAttribute("type", type);
      this.classList.toggle("bi-eye");
      this.classList.toggle("bi-eye-slash");
    });
  </script>
</body>
</html>
