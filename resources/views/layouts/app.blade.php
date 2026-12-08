<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Informasi Klinik')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-wrapper">

    {{-- SIDEBAR --}}
    <aside class="app-sidebar">
        <a class="sidebar-brand" href="{{ route('dashboard') }}">
            <span class="brand-logo"><i class="bi bi-hospital"></i></span>
            <span>Master Praktikum</span>
        </a>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('pasien.index') }}"
                   class="{{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Pasien
                </a>
            </li>
            <li>
                <a href="{{ route('dokter.index') }}"
                   class="{{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Data Dokter
                </a>
            </li>
            <li>
                <a href="{{ route('poli.index') }}"
                   class="{{ request()->routeIs('poli.*') ? 'active' : '' }}">
                    <i class="bi bi-buildings"></i> Data Poli
                </a>
            </li>
            <li>
                <a href="{{ route('pendaftaran.index') }}"
                   class="{{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Pendaftaran
                </a>
            </li>
            <li>
                <a href="{{ url('/jadwal') }}"
                   class="{{ request()->is('jadwal*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> Jadwal Dokter
                </a>
            </li>
        </ul>
    </aside>

    {{-- AREA UTAMA --}}
    <div class="app-main">
        <header class="app-topbar">
            <button type="button" id="sidebarToggle" class="btn-toggle" aria-label="Buka atau tutup menu">
                <i class="bi bi-list"></i>
            </button>

            <div class="topbar-user">
    @auth
        <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        <span>{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}" class="ms-3">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    @endauth
</div>
        </header>

        <main class="app-content">
            @yield('content')
        </main>

        <footer class="app-footer">
            <strong>Copyright &copy; {{ date('Y') }} Master Praktikum.</strong>
            <span>Sistem Informasi Klinik</span>
        </footer>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        var kelas = window.innerWidth < 992 ? 'sidebar-open' : 'sidebar-collapsed';
        document.body.classList.toggle(kelas);
    });
</script>
</body>
</html>