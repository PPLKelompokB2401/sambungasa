<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | SambungAsa</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Circle Logo SambungAsa_Versi Cream.png') }}">
    <link rel="stylesheet" href="{{ asset('css/sambungasa.css') }}">
    @stack('styles')
</head>
<body style="background-color: var(--surface);">
    <!-- Topbar -->
    <header class="navbar navbar-light">
        <div class="container-fluid navbar-inner">
            <div class="d-flex align-center gap-3">
                <a href="{{ url('/') }}" class="navbar-brand">
                    <img src="{{ asset('images/Circle Logo SambungAsa_Versi Cream.png') }}" alt="Logo SambungAsa" style="width: 42px; height: 42px; border-radius: 50%; object-fit: cover;">
                    <span class="brand-text">Sambung<span class="brand-asa">Asa</span></span>
                </a>
                <span class="badge {{ auth()->user()->isAdmin() ? 'badge-danger' : (auth()->user()->isSchool() ? 'badge-info' : 'badge-neutral') }}">
                    {{ auth()->user()->isAdmin() ? 'Admin Portal' : (auth()->user()->isSchool() ? 'Sekolah 3T' : 'Donatur / Mitra') }}
                </span>
            </div>

            <div class="d-flex align-center gap-3">
                <a href="{{ url('/') }}" class="text-sm text-muted" target="_blank" title="Lihat Website Publik">
                    Lihat Web Publik ↗
                </a>

                @php
                    $unreadNotifCount = auth()->user()->notifications()->whereNull('read_at')->count();
                @endphp
                <a href="{{ route('notifications.index') }}" class="btn btn-outline btn-sm" title="Pemberitahuan Sistem dan Email">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span>Notifikasi</span>
                    @if($unreadNotifCount > 0)
                        <span class="badge badge-danger" style="font-size: 10px; padding: 1px 6px;">{{ $unreadNotifCount }}</span>
                    @endif
                </a>

                <div class="d-flex align-center gap-2">
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--surface-alt); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--text-primary);">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="d-none d-md-block" style="text-align: left;">
                        <div style="font-size: 13px; font-weight: 700; line-height: 1.2;">{{ auth()->user()->name }}</div>
                        <div style="font-size: 11px; color: var(--text-secondary);">
                            Status: <span class="badge {{ auth()->user()->isActive() ? 'badge-success' : 'badge-warning' }}" style="padding: 1px 5px; font-size: 9px;">{{ auth()->user()->status }}</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm" style="border-radius: var(--radius-pill);">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Shell -->
    <div class="dashboard-shell">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                @if(auth()->user()->isAdmin())
                    <li class="sidebar-heading">Ringkasan</li>
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                            <span>Dashboard Admin</span>
                        </a>
                    </li>

                    <li class="sidebar-heading">Verifikasi & Moderasi</li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <span>Kelola Pengguna</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.schools.index') }}" class="sidebar-link {{ request()->routeIs('admin.schools.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            <span>Verifikasi Sekolah 3T</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.needs.index') }}" class="sidebar-link {{ request()->routeIs('admin.needs.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            <span>Moderasi Kebutuhan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.pledges.index') }}" class="sidebar-link {{ request()->routeIs('admin.pledges.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                            <span>Kelola Komitmen (Pledge)</span>
                        </a>
                    </li>

                    <li class="sidebar-heading">Laporan & Audit</li>
                    <li>
                        <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                            <span>Laporan & Ekspor CSV</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.activity-logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            <span>Log Aktivitas (F-24)</span>
                        </a>
                    </li>
                @elseif(auth()->user()->isSchool())
                    <li class="sidebar-heading">Menu Sekolah</li>
                    <li>
                        <a href="{{ route('school.dashboard') }}" class="sidebar-link {{ request()->routeIs('school.dashboard') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                            <span>Dashboard Sekolah</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('school.profile.edit') }}" class="sidebar-link {{ request()->routeIs('school.profile.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>Profil & Lokasi Sekolah</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('school.needs.index') }}" class="sidebar-link {{ request()->routeIs('school.needs.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            <span>Kebutuhan Sekolah</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('school.pledges.index') }}" class="sidebar-link {{ request()->routeIs('school.pledges.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                            <span>Bantuan Masuk & Tracking</span>
                        </a>
                    </li>
                @else
                    <li class="sidebar-heading">Menu Donatur / Mitra</li>
                    <li>
                        <a href="{{ route('contributor.dashboard') }}" class="sidebar-link {{ request()->routeIs('contributor.dashboard') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                            <span>Dashboard Donatur</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contributor.profile.edit') }}" class="sidebar-link {{ request()->routeIs('contributor.profile.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>Profil & Legalitas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contributor.pledges.index') }}" class="sidebar-link {{ request()->routeIs('contributor.pledges.*') ? 'active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                            <span>Komitmen Bantuan Saya</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.needs.index') }}" class="sidebar-link">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <span>Jelajahi Kebutuhan Baru</span>
                        </a>
                    </li>
                @endif
            </ul>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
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
                        <strong>Periksa kembali form:</strong>
                        <ul style="margin-left: 20px; margin-top: 4px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
