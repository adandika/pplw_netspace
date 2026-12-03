
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | NetSpace</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary: #1769d2;
            --primary-dark: #0754b8;
            --sidebar-bg: #f0f4fc;
            --page-bg: #f7f9fe;
            --text: #24334a;
            --muted: #718096;
            --border: #e5eaf3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--page-bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .app-sidebar {
            width: 235px;
            background: var(--sidebar-bg);
            padding: 22px 14px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: 0.3s;
        }

        .sidebar-brand {
            padding: 5px 12px 30px;
        }

        .sidebar-brand a {
            color: var(--primary);
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .brand-icon {
            background: var(--primary);
            color: white;
            border-radius: 6px;
            padding: 3px 6px;
            margin-right: 6px;
        }

        .sidebar-label {
            font-size: 11px;
            color: var(--muted);
            font-weight: 700;
            padding: 18px 12px 8px;
            letter-spacing: 0.8px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            border-radius: 8px;
            color: #53627a;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar-menu a i {
            font-size: 17px;
            width: 20px;
        }

        .sidebar-menu a:hover {
            background: #e1eaff;
            color: var(--primary);
        }

        .sidebar-menu a.active {
            background: var(--primary);
            color: white;
            font-weight: 600;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        /* MAIN AREA */
        .main-area {
            flex: 1;
            min-width: 0;
        }

        /* HEADER */
        .app-header {
            height: 72px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .menu-toggle {
            border: none;
            background: transparent;
            font-size: 22px;
            color: #53627a;
            cursor: pointer;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .notification {
            position: relative;
            font-size: 19px;
            color: #64748b;
        }

        .notification-dot {
            position: absolute;
            width: 7px;
            height: 7px;
            background: #e74c3c;
            border-radius: 50%;
            top: 0;
            right: -2px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #dce9ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .logout-button {
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover {
            color: #dc3545;
        }

        /* CONTENT */
        .content-area {
            padding: 27px 30px;
            min-height: calc(100vh - 125px);
        }

        .page-heading {
            margin-bottom: 23px;
        }

        .page-heading h2 {
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        /* ALERT */
        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #e7f8ee;
            color: #198754;
        }

        .alert-danger {
            background: #fdeaea;
            color: #dc3545;
        }

        /* FOOTER */
        .app-footer {
            padding: 17px 30px;
            background: white;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 13px;
            display: flex;
            justify-content: space-between;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .app-sidebar {
                width: 70px;
                padding: 18px 8px;
            }

            .sidebar-brand {
                padding: 5px 0 25px;
                text-align: center;
            }

            .sidebar-brand a {
                font-size: 0;
            }

            .brand-icon {
                font-size: 17px;
                margin: 0;
            }

            .sidebar-label,
            .sidebar-menu a span {
                display: none;
            }

            .sidebar-menu a {
                justify-content: center;
                padding: 12px 5px;
            }

            .sidebar-menu a i {
                font-size: 19px;
            }

            .app-header {
                padding: 0 15px;
            }

            .content-area {
                padding: 22px 15px;
            }

            .profile-name {
                display: none;
            }

            .app-footer {
                padding: 15px;
                flex-wrap: wrap;
                gap: 8px;
            }
        }

        @media (max-width: 480px) {
            .header-right {
                gap: 13px;
            }

            .content-area {
                padding: 18px 12px;
            }
        }
        /* DASHBOARD STATISTICS */
.small-box {
    position: relative;
    display: block;
    border-radius: 9px;
    padding: 20px;
    min-height: 125px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.small-box .inner h3 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
}

.small-box .inner p {
    font-size: 14px;
    margin-bottom: 0;
}

.small-box-icon {
    position: absolute;
    right: 18px;
    top: 25px;
    font-size: 48px;
    opacity: 0.2;
}

.text-bg-primary {
    background: #1769d2 !important;
    color: white !important;
}

.text-bg-success {
    background: #e6f7ed !important;
    color: #198754 !important;
}

.text-bg-warning {
    background: #fff4d6 !important;
    color: #946200 !important;
}

.text-bg-info {
    background: #e1f3ff !important;
    color: #0876bd !important;
}

.card {
    border: 1px solid #e5eaf3;
    border-radius: 9px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    margin-bottom: 20px;
}

.card-header {
    background: white;
    padding: 15px 18px;
    border-bottom: 1px solid #e5eaf3;
}

.card-body {
    padding: 18px;
}

.card-title {
    font-size: 15px;
}
    </style>
</head>

<body>

<div class="app-wrapper">

    @php
        $role = auth()->user()->role->nama_role ?? '';
        $isAdmin = $role === 'admin';
    @endphp

    <!-- SIDEBAR -->
    <aside class="app-sidebar">

        <div class="sidebar-brand">
            <a href="{{ $isAdmin ? route('admin.home') : route('customer.home') }}">
                <span class="brand-icon">N</span> NETSPACE
            </a>
        </div>

        <div class="sidebar-menu">

            @if($isAdmin)

                <a href="{{ route('admin.home') }}"
                   class="{{ request()->routeIs('admin.home') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Home</span>
                </a>

                <div class="sidebar-label">PC MANAGEMENT</div>

                <a href="{{ route('admin.pc.index') }}"
                   class="{{ request()->routeIs('admin.pc.*') ? 'active' : '' }}">
                    <i class="bi bi-pc-display"></i>
                    <span>Data PC</span>
                </a>

                <a href="{{ route('admin.kategori-pc.index') }}"
                   class="{{ request()->routeIs('admin.kategori-pc.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Kategori PC</span>
                </a>

                <a href="{{ route('admin.area_warnet.index') }}"
                   class="{{ request()->routeIs('admin.area_warnet.*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt"></i>
                    <span>Area Warnet</span>
                </a>

                <div class="sidebar-label">TRANSACTIONS</div>

                <a href="{{ route('admin.pembayaran.index') }}"
                   class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Pembayaran</span>
                </a>

                <a href="{{ route('admin.sesi.index') }}"
                   class="{{ request()->routeIs('admin.sesi.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Manajemen Sesi</span>
                </a>

                <a href="{{ route('admin.perpanjangan.index') }}"
                   class="{{ request()->routeIs('admin.perpanjangan.*') ? 'active' : '' }}">
                    <i class="bi bi-hourglass-split"></i>
                    <span>Perpanjangan</span>
                </a>

            @elseif($role === 'customer')

                <a href="{{ route('customer.home') }}"
                   class="{{ request()->routeIs('customer.home') ? 'active' : '' }}">
                    <i class="bi bi-house"></i>
                    <span>Dashboard</span>
                </a>

                <div class="sidebar-label">LAYANAN</div>

                <a href="{{ route('customer.penyewaan.index') }}"
                   class="{{ request()->routeIs('customer.penyewaan.*') ? 'active' : '' }}">
                    <i class="bi bi-pc-display"></i>
                    <span>Penyewaan PC</span>
                </a>

                <a href="{{ route('customer.pembayaran.index') }}"
                   class="{{ request()->routeIs('customer.pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>
                    <span>Pembayaran</span>
                </a>

                <a href="{{ route('customer.perpanjangan.index') }}"
                   class="{{ request()->routeIs('customer.perpanjangan.*') ? 'active' : '' }}">
                    <i class="bi bi-hourglass-split"></i>
                    <span>Perpanjangan</span>
                </a>

            @endif

        </div>

        <div class="sidebar-bottom">
            <div class="sidebar-menu">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- MAIN AREA -->
    <div class="main-area">

        <!-- HEADER -->
        <header class="app-header">

            <div class="header-left">
                <button class="menu-toggle" type="button" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="header-right">

                <a href="#" class="notification" aria-label="Notifikasi">
                    <i class="bi bi-bell"></i>
                    <span class="notification-dot"></span>
                </a>

                <div class="profile">
                    <div class="profile-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>

                    <span class="profile-name">
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="profile-name">Logout</span>
                    </button>
                </form>

            </div>

        </header>

        <!-- CONTENT -->
        <main class="content-area">

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

        <!-- FOOTER -->
        <footer class="app-footer">
            <span><strong>NETSPACE</strong> &copy; {{ date('Y') }}</span>
            <span>Internet Cafe Management System</span>
        </footer>

    </div>

</div>

<script>
    function toggleSidebar() {
        const sidebar = document.querySelector('.app-sidebar');

        if (window.innerWidth > 768) {
            sidebar.style.display =
                sidebar.style.display === 'none' ? 'flex' : 'none';
        } else {
            sidebar.style.width =
                sidebar.style.width === '70px' ? '235px' : '70px';
        }
    }
</script>

@stack('scripts')

</body>
</html>
