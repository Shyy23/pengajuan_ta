<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard')</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
:root {
    --primary: #2d5be3;
    --primary-light: #4a74f7;
    --bg: #f7f9fc;
    --sidebar-bg: #ffffff;
    --hover-bg: #eef3ff;
    --text-dark: #1b1f3b;
    --text-light: #6b7280;
    --radius: 14px;
    --shadow: 0 8px 20px rgba(0,0,0,0.06);
}

* {
    margin: 0; padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    display: flex;
    background: var(--bg);
    color: var(--text-dark);
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 240px;
    background: var(--sidebar-bg);
    border-right: 1px solid #e7ebf4;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: fixed;
    top: 0; left: 0; bottom: 0;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
}

/* Logo */
.sidebar .logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 35px 0 24px;
    border-bottom: 1px solid #edf0f6;
    background: linear-gradient(180deg, #fff 0%, #f8faff 100%);
}

.sidebar .logo img {
    width: 44px;
    height: 44px;
    object-fit: contain;
    filter: drop-shadow(0 0 8px rgba(45,91,227,0.25));
    transition: transform 0.3s ease;
}

.sidebar .logo img:hover {
    transform: scale(1.08);
}

.sidebar .logo span {
    font-size: 16px;
    font-weight: 700;
    color: var(--primary);
    letter-spacing: 0.4px;
}

/* Menu */
.sidebar ul {
    list-style: none;
    padding: 25px 18px;
}

.sidebar ul li {
    margin-bottom: 8px;
    position: relative;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--text-light);
    font-weight: 500;
    padding: 10px 14px;
    border-radius: var(--radius);
    transition: all 0.25s ease;
    position: relative;
}

/* Hover */
.sidebar ul li a:hover {
    color: var(--primary);
    background: var(--hover-bg);
    box-shadow: 0 3px 10px rgba(45,91,227,0.08);
    transform: translateX(4px);
}

/* Aktif (highlight elegan) */
.sidebar ul li a.active {
    background: linear-gradient(90deg, var(--primary) 0%, var(--primary-light) 100%);
    color: #fff;
    box-shadow: 0 6px 14px rgba(45,91,227,0.25);
    transform: translateX(2px);
}

.sidebar ul li a.active i {
    color: #fff;
}

.sidebar ul li a.active::before {
    content: "";
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 65%;
    background: #fff;
    border-radius: 6px;
}

/* Logout */
.logout {
    padding: 20px;
    border-top: 1px solid #edf0f6;
    background: #fafbff;
}

.logout a {
    background: var(--primary);
    color: #fff;
    padding: 10px 0;
    border-radius: var(--radius);
    display: block;
    text-align: center;
    font-weight: 600;
    letter-spacing: 0.3px;
    transition: 0.3s;
    box-shadow: 0 4px 12px rgba(45,91,227,0.2);
}

.logout a:hover {
    background: var(--primary-light);
    transform: translateY(-2px);
}

/* Main Content */
.main-content {
    margin-left: 240px;
    width: calc(100% - 240px);
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background: var(--bg);
    transition: 0.3s;
}

/* Page Content */
.page-content {
    padding: 40px;
}

/* Responsif */
@media (max-width: 768px) {
    .sidebar {
        width: 70px;
    }
    .sidebar .logo span,
    .sidebar ul li a span {
        display: none;
    }
    .main-content {
        margin-left: 70px;
        width: calc(100% - 70px);
    }
}
</style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="logo">
            <img src="{{ asset('images/fsi.png') }}" alt="Logo FSI">
            <span>FSI UNJANI</span>
        </div>

        <ul>
            @yield('menu')
        </ul>
    </div>

    <div class="logout">
        <a href="{{ route('logout') }}">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</div>

<div class="main-content">
    <div class="page-content">
        @yield('content')
    </div>
</div>

</body>
</html>
