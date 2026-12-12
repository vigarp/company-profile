    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                NexaTech - Company Profile
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav" style="visibility: visible !important;">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" class="nav-link {{ request()->is('about*') || request()->is('tentang*') ? 'active fw-bold' : '' }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.*') ? 'active fw-bold' : '' }}">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active fw-bold' : '' }}">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('gallery') }}" class="nav-link {{ request()->routeIs('gallery') ? 'active fw-bold' : '' }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact*') ? 'active fw-bold' : '' }}">Kontak</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" class="btn btn-light btn-sm mt-1 fw-semibold text-primary">
                            {{ auth()->check() ? 'Dashboard Admin' : 'Admin Login' }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
