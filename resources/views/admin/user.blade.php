<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Portal Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background-color: #0077b6;
        }

        .navbar-brand, .nav-link, .dropdown-item {
            color: #fff !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #00b4d8 !important;
        }

        .container-content {
            padding: 40px 20px;
        }

        footer {
            text-align: center;
            padding: 15px;
            background: #0b0c10;
            color: #ccc;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('user.dashboard') }}">
                <i class="fa-solid fa-graduation-cap me-2"></i>Portal Mahasiswa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'text-warning' : '' }}" href="{{ route('user.dashboard') }}">
                            <i class="fa-solid fa-house me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.pengajuan') ? 'text-warning' : '' }}" href="{{ route('user.pengajuan') }}">
                            <i class="fa-solid fa-file-lines me-1"></i> Pengajuan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.profil') ? 'text-warning' : '' }}" href="{{ route('user.profil') }}">
                            <i class="fa-solid fa-user me-1"></i> Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container-content">
        @yield('content')
    </div>

    <footer>
        <p>© {{ date('Y') }} Fakultas Sains & Informatika | Universitas Jenderal Achmad Yani</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
