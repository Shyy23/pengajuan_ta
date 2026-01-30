<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6fa;
            font-family: 'Poppins', sans-serif;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #0b0c10;
            color: #fff;
            position: fixed;
            height: 100%;
            padding-top: 20px;
            transition: all 0.3s;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 20px;
            color: #00b4d8;
            font-weight: 700;
        }

        .sidebar a {
            display: block;
            color: #ddd;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #0077b6;
            color: #fff;
        }

        /* Header */
        .topbar {
            height: 60px;
            background: #0077b6;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            margin-left: 260px;
            width: calc(100% - 260px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* Content area */
        .content {
            margin-left: 260px;
            padding: 30px;
            flex-grow: 1;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }
            .topbar, .content {
                margin-left: 200px;
                width: calc(100% - 200px);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                left: -250px;
            }
            .sidebar.active {
                left: 0;
            }
            .topbar {
                margin-left: 0;
                width: 100%;
            }
            .content {
                margin-left: 0;
            }
            .menu-toggle {
                cursor: pointer;
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h4><i class="fa-solid fa-user-gear me-2"></i>Admin Panel</h4>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line me-2"></i> Dashboard
        </a>
        <a href="{{ route('admin.pengajuan') }}" class="{{ request()->routeIs('admin.pengajuan') ? 'active' : '' }}">
            <i class="fa-solid fa-folder-open me-2"></i> Kelola Pengajuan
        </a>
        <a href="{{ route('admin.profil') }}" class="{{ request()->routeIs('admin.profil') ? 'active' : '' }}">
            <i class="fa-solid fa-user me-2"></i> Profil User
        </a>
        <a href="{{ route('logout') }}">
            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
        </a>
    </div>

    <!-- Header -->
    <div class="topbar">
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-bars menu-toggle me-3 d-md-none" onclick="toggleSidebar()"></i>
            <h5 class="m-0">@yield('roleName', 'Admin Panel')</h5>
        </div>
        <div>
            <span><i class="fa-solid fa-user-shield me-2"></i>{{ Auth::user()->name ?? 'Admin' }}</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }
    </script>

</body>
</html>
