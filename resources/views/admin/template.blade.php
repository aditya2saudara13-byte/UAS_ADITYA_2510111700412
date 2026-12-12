<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - RuangAksara</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('DataTables/DataTables/datatables.min.css') }}">
    <script src="{{ asset('DataTables/DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <style>
        :root { --sb-w: 275px; }
        body { background: #f4f6f9; }

        /* ===== Sidebar ===== */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; width: var(--sb-w);
            background: linear-gradient(180deg, #1e2f45 0%, #16222f 100%);
            color: #fff; display: flex; flex-direction: column; z-index: 100;
        }
        .sidebar-brand {
            display: flex; justify-content: space-between; align-items: center;
            padding: 22px 22px 18px; border-bottom: 1px solid rgba(255, 255, 255, .12);
            font-size: 1.5rem; font-weight: 700;
        }
        .sidebar-brand i { font-size: 1.5rem; opacity: .8; }
        .sidebar-menu { padding: 14px 12px; flex: 1; overflow-y: auto; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 14px;
            padding: 12px 14px; margin-bottom: 6px; border-radius: 10px;
            color: rgba(255, 255, 255, .7); text-decoration: none; font-size: 1.05rem;
        }
        .sidebar-menu a i { font-size: 1.25rem; width: 26px; text-align: center; }
        .sidebar-menu a:hover { background: rgba(255, 255, 255, .08); color: #fff; }
        .sidebar-menu a.active { background: rgba(255, 255, 255, .16); color: #fff; }
        .sidebar-footer { padding: 18px; }
        .btn-logout {
            width: 100%; padding: 10px; border-radius: 8px; background: transparent;
            border: 1px solid #dc3545; color: #ff6b78;
        }
        .btn-logout:hover { background: #dc3545; color: #fff; }

        /* ===== Konten ===== */
        .main { margin-left: var(--sb-w); padding: 24px 32px; }
        .page-title { font-size: 2.2rem; font-weight: 700; margin: 0; }
        .avatar {
            width: 46px; height: 46px; border-radius: 50%; background: #0d6efd; color: #fff;
            display: flex; align-items: center; justify-content: center; font-weight: 700;
        }

        /* ===== Kartu statistik ===== */
        .stat-card {
            background: #fff; border-radius: 6px; border-left: 5px solid var(--c);
            box-shadow: 0 2px 8px rgba(0, 0, 0, .12); padding: 22px; height: 100%;
        }
        .stat-card .stat-title { font-size: 1.4rem; }
        .stat-card .stat-number { font-size: 3.4rem; font-weight: 700; line-height: 1.1; }
        .stat-card .stat-icon { font-size: 3.4rem; color: var(--c); }
        .stat-card a { color: var(--c); text-decoration: none; font-size: 1.1rem; }
        .stat-card a:hover { text-decoration: underline; }

        /* ===== Tabel ===== */
        .table-card { background: #fff; border: 1px solid #dee2e6; border-radius: 10px; overflow: hidden; }
        .table-card table { margin-bottom: 0; }
        .table-card thead th { background: #f1f4f8; font-size: 1.05rem; padding: 14px 12px; }
        .table-card td { vertical-align: middle; padding: 12px; }
        .book-thumb { width: 70px; border: 1px solid #dee2e6; border-radius: 8px; padding: 4px; background: #fff; }
        .genre-badge {
            display: inline-block; margin-top: 6px; padding: 3px 12px; border-radius: 999px;
            background: #dfe5ec; color: #2b3a4a; font-size: .85rem;
        }

        /* ===== Responsif: sidebar jadi ikon saja ===== */
        @media (max-width: 991.98px) {
            :root { --sb-w: 68px; }
            .sidebar .label, .sidebar-brand .brand-text { display: none; }
            .sidebar-brand { justify-content: center; padding: 22px 0; }
            .sidebar-menu { padding: 14px 8px; }
            .sidebar-menu a { justify-content: center; padding: 12px 0; }
            .sidebar-footer { padding: 12px 8px; }
            .main { padding: 20px 16px; }
            .page-title { font-size: 1.8rem; }
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-text">Admin Panel</span>
            <i class="bi bi-book"></i>
        </div>

<nav class="sidebar-menu">
            <a href="{{ route('admin.home') }}" class="{{ request()->routeIs('admin.home') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span class="label">Dashboard</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i><span class="label">Profil Restoran</span>
            </a>
            <a href="{{ route('admin.menu.index') }}" class="{{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                <i class="bi bi-egg-fried"></i><span class="label">Menu Restoran</span>
            </a>
            <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i><span class="label">Artikel</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i><span class="label">Users</span>
            </a>
            <a href="{{ url('/') }}" target="_blank">
                <i class="bi bi-globe"></i><span class="label">Lihat Website</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i><span class="label"> Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="page-title">@yield('title', 'Dashboard Admin')</h1>
                @hasSection('subtitle')
                    <p class="mb-0 mt-1">@yield('subtitle')</p>
                @endif
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Halo, {{ Auth::user()->name }}!</span>
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>