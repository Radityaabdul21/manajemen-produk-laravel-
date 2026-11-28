<nav class="navbar navbar-expand-lg navbar-dark bg-primary py-3 mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Belajar Laravel 12</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="{{ url('/about') }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('product*') ? 'active' : '' }}" href="{{ url('/product') }}">Produk Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('category*') ? 'active' : '' }}" href="{{ url('/category') }}">Kategori Produk</a>
                </li>
            </ul>
        </div>
    </div>
</nav>