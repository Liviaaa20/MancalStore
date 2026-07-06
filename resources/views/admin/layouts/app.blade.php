<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Mancal Store</title>
    @vite(['resources/css/app.css', 'resources/css/admin-theme.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="wds-sidebar overflow-y-auto flex flex-col">
            <div class="wds-brand">
                <p class="wds-brand-eyebrow">Admin Panel</p>
                <h2 class="wds-brand-name">Mancal Store</h2>
                <div class="wds-brand-rule"></div>
            </div>

            <nav class="wds-nav">
                <a href="{{ route('admin.dashboard') }}" class="wds-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.3"/><rect x="14" y="3" width="7" height="5" rx="1.3"/><rect x="14" y="12" width="7" height="9" rx="1.3"/><rect x="3" y="16" width="7" height="5" rx="1.3"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="wds-nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/></svg>
                    <span>Pesanan</span>
                </a>
                <a href="{{ route('admin.customers.index') }}" class="wds-nav-link {{ request()->routeIs('admin.customers.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3.5 19c0-3 2.5-5 5.5-5s5.5 2 5.5 5"/><circle cx="17" cy="9" r="2.3"/><path d="M15.8 14.2c2.3.3 3.9 1.9 3.9 4.3"/></svg>
                    <span>Pelanggan</span>
                </a>
                <a href="{{ route('admin.portfolios.index') }}" class="wds-nav-link {{ request()->routeIs('admin.portfolios.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="1.5"/><circle cx="8.5" cy="9.5" r="1.6"/><path d="M3 15l5-4 4 3 4-5 5 6"/></svg>
                    <span>Portfolio</span>
                </a>
                <a href="{{ route('admin.services.index') }}" class="wds-nav-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 6.5l3 3-8 8-3.5.5.5-3.5 8-8z"/><path d="M17 4l3 3"/></svg>
                    <span>Layanan</span>
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="wds-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><path d="M12 3l2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1-5.4 3.1 1.3-6-4.6-4.1 6.1-.6z"/></svg>
                    <span>Testimoni</span>
                </a>
                <a href="{{ route('admin.articles.index') }}" class="wds-nav-link {{ request()->routeIs('admin.articles.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v13a1 1 0 01-1 1H6a1 1 0 01-1-1V4a1 1 0 011-1z"/><path d="M9 11h6M9 15h6M9 7h3"/></svg>
                    <span>Artikel</span>
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="wds-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 13.5a1.7 1.7 0 000-3l1-1.7-1.7-1.7-1.7 1a1.7 1.7 0 00-3 0l-1-1.7-1.7 1.7 1 1.7a1.7 1.7 0 00-3 0l-1.7-1 -1.7 1.7 1 1.7a1.7 1.7 0 000 3l-1 1.7 1.7 1.7 1.7-1a1.7 1.7 0 003 0l1 1.7 1.7-1.7-1-1.7a1.7 1.7 0 003 0l1.7 1 1.7-1.7z"/></svg>
                    <span>Pengaturan</span>
                </a>
            </nav>

            <div class="wds-sidebar-foot">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="wds-logout-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a1 1 0 01-1-1V4a1 1 0 011-1h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="wds-header">
                <div class="px-8 py-5 flex justify-between items-center">
                    <h1 class="wds-header-title">@yield('page_title', 'Dashboard')</h1>
                    <div class="flex items-center gap-3">
                        <span class="wds-user-name">{{ auth()->user()->name }}</span>
                        <div class="wds-avatar">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="wds-main flex-1 overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>