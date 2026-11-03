<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container flex-column align-items-start">

        <div class="d-flex justify-content-between align-items-center w-100">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Sistem Informasi Klinik</a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menuUtama"
                    aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse w-100" id="menuUtama">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}"
                       href="{{ route('pasien.index') }}">Pasien</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}"
                       href="{{ route('dokter.index') }}">Dokter</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('poli.*') ? 'active' : '' }}"
                       href="{{ route('poli.index') }}">Poli</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}"
                       href="{{ route('pendaftaran.index') }}">Pendaftaran</a>
                </li>
            </ul>
        </div>

    </div>
</nav>