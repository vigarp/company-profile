    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                NexaTech - Company Profile
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav" style="visibility: visible !important;">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/about') }}" class="nav-link {{ request()->is('about*') || request()->is('tentang*') ? 'active fw-bold' : '' }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/layanan') }}" class="nav-link {{ request()->is('layanan*') ? 'active fw-bold' : '' }}">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/kontak') }}" class="nav-link {{ request()->is('kontak*') ? 'active fw-bold' : '' }}">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

