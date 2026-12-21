<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SambungAsa') | Menghubungkan Sekolah 3T dengan Bantuan Pendidikan</title>
    <meta name="description" content="@yield('meta_description', 'Platform transparansi dan kolaborasi menghubungkan sekolah di daerah tertinggal, terdepan, dan terluar (3T) dengan donatur, relawan, dan organisasi.')">
    <link rel="icon" type="image/png" href="{{ asset('images/Circle Logo SambungAsa_Versi Cream.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sambungasa.css') }}">
    @stack('styles')
</head>
<body>
    <!-- Top Navbar -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ url('/') }}" class="navbar-brand">
                <img src="{{ asset('images/Circle Logo SambungAsa_Versi Cream.png') }}" alt="Logo SambungAsa" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover;">
                <span class="brand-text">Sambung<span class="brand-asa">Asa</span></span>
                <span class="brand-badge">3T</span>
            </a>

            <nav class="navbar-nav">
                <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('public.needs.index') }}" class="nav-link {{ request()->routeIs('public.needs.*') ? 'active' : '' }}">Daftar Kebutuhan</a>
                <a href="{{ route('public.schools.index') }}" class="nav-link {{ request()->routeIs('public.schools.*') ? 'active' : '' }}">Direktori Sekolah</a>
                <a href="{{ route('public.regions.index') }}" class="nav-link {{ request()->routeIs('public.regions.*') ? 'active' : '' }}">Wilayah 3T</a>
                <a href="{{ route('public.statistics') }}" class="nav-link {{ request()->routeIs('public.statistics') ? 'active' : '' }}">Statistik & Dampak</a>
            </nav>

            <div class="d-flex align-center gap-2">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-nav-gold btn-sm">Dashboard Admin</a>
                    @elseif(auth()->user()->isSchool())
                        <a href="{{ route('school.dashboard') }}" class="btn btn-nav-gold btn-sm">Dashboard Sekolah</a>
                    @else
                        <a href="{{ route('contributor.dashboard') }}" class="btn btn-nav-gold btn-sm">Dashboard Donatur</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-nav-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-nav-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-nav-gold btn-sm">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @if(session('success') || session('error') || session('warning') || session('info') || $errors->any())
            <div class="container mt-4">
                @if(session('success'))
                    <div class="alert alert-success">
                        <span>✓</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">
                        <span>⚠</span>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning">
                        <span>!</span>
                        <div>{{ session('warning') }}</div>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <span>⚠</span>
                        <div>
                            <strong>Terdapat kesalahan:</strong>
                            <ul style="margin-left: 20px; margin-top: 4px;">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Coastal Silhouette Landscape Divider -->
    <div class="coastal-silhouette-wrap" aria-hidden="true">
        <svg class="coastal-silhouette-svg" viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120H1440V45C1380 40 1310 55 1250 50C1170 42 1100 25 1020 30C940 35 880 60 800 55C720 50 670 30 590 35C510 40 450 65 370 60C290 55 220 38 140 42C70 46 30 52 0 55V120Z" fill="#2C0A10"/>
            <!-- Stilt Houses & Phinisi Boat silhouettes -->
            <path d="M220 40H245V48H220z M225 48V62 M240 48V62 M215 40L232 28L250 40H215z" fill="#3D1219"/>
            <path d="M960 35L980 18L1000 35H960z M970 35V45 M990 35V45" fill="#3D1219"/>
            <!-- Small Traditional Nusantara Boat -->
            <path d="M640 48C655 48 675 52 690 52L685 45L645 45L640 48Z M665 45V28L680 38L665 41" fill="#47161F"/>
            <!-- Distant Hills -->
            <path d="M0 55C90 48 180 32 280 36C380 40 460 22 560 28C660 34 760 18 860 24C960 30 1060 14 1160 22C1260 30 1350 44 1440 45V120H0V55Z" fill="#2C0A10" fill-opacity="0.6"/>
        </svg>
    </div>

    <!-- Footer -->
    <footer class="footer footer-maroon">
        <div class="container">
            <div class="footer-inner">
                <div class="footer-col" style="max-width:360px;">
                    <a href="{{ url('/') }}" class="footer-brand mb-3 d-inline-flex align-center gap-2">
                        <img src="{{ asset('images/Circle Logo SambungAsa_Versi Cream.png') }}" alt="Logo SambungAsa" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover;">
                        <span class="brand-text text-white">Sambung<span class="brand-asa">Asa</span></span>
                        <span class="brand-badge">3T</span>
                    </a>
                    <p class="footer-tagline" style="font-family: var(--font-serif); font-size: 17px; font-style: italic; color: #E5A83B; margin-bottom: 12px; line-height: 1.4;">
                        Bahagia bersama, menyambung asa di tapal batas.
                    </p>
                    <p class="text-xs" style="color: rgba(255, 255, 255, 0.72); line-height: 1.6;">
                        Platform gotong royong non-tunai yang menghubungkan langsung donatur dan relawan ke sekolah di kawasan 3T Papua, Kalimantan, dan Sulawesi.
                    </p>

                    <!-- Social Pill Buttons -->
                    <div class="social-pills-wrap mt-4 d-flex align-center gap-2">
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="social-pill" title="Instagram">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        </a>
                        <a href="https://tiktok.com" target="_blank" rel="noopener" class="social-pill" title="TikTok">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>
                        </a>
                        <a href="https://wa.me" target="_blank" rel="noopener" class="social-pill" title="WhatsApp">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                        </a>
                        <a href="mailto:halo@sambungasa.id" class="social-pill" title="Email Kami">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">Ikut</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('public.needs.index') }}">Daftar Kebutuhan</a></li>
                        <li><a href="{{ route('public.schools.index') }}">Direktori Sekolah 3T</a></li>
                        <li><a href="{{ route('public.regions.index') }}">Daftar Wilayah 3T</a></li>
                        <li><a href="{{ route('public.statistics') }}">Statistik Publik</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4 class="footer-title">Kenal</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('register', ['role' => 'contributor']) }}">Daftar Jadi Donatur/Relawan</a></li>
                        <li><a href="{{ route('register', ['role' => 'school']) }}">Daftarkan Sekolah 3T</a></li>
                        <li><a href="{{ route('login') }}">Masuk Akun</a></li>
                        <li><a href="{{ route('public.statistics') }}">Transparansi & Alur BAST</a></li>
                    </ul>
                </div>

                <div class="footer-col" style="max-width: 290px;">
                    <h4 class="footer-title">Fokus Wilayah 3T</h4>
                    <div class="footer-map-card">
                        <div class="d-flex align-center gap-2 mb-2">
                            <span style="font-size: 16px;">📍</span>
                            <span class="text-xs font-bold text-white">Papua • Kalimantan • Sulawesi</span>
                        </div>
                        <p class="text-xs" style="color: rgba(255, 255, 255, 0.7); line-height: 1.5; margin: 0;">
                            Penyaluran logistik fisik dan relawan mengajar diprioritaskan untuk sekolah pulau terluar & pedalaman tapal batas.
                        </p>
                        <div class="mt-3 pt-2" style="border-top: 1px dashed rgba(255, 255, 255, 0.15);">
                            <a href="{{ route('public.regions.index') }}" class="text-xs" style="color: #E5A83B; font-weight: 600;">Lihat Peta Wilayah →</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom-bar d-flex justify-between align-center flex-wrap gap-2 text-xs">
                <div>&copy; {{ date('Y') }} SambungAsa. Inisiatif Gotong Royong Pendidikan 3T Indonesia.</div>
                <div class="d-flex align-center gap-3">
                    <span style="color: rgba(255, 255, 255, 0.6);">Bukan Marketplace Uang</span>
                    <span style="color: rgba(255, 255, 255, 0.3);">•</span>
                    <span style="color: rgba(255, 255, 255, 0.6);">Mendukung SDGs 10</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
