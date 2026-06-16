<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.app_name') }} - @yield('title')</title>

    <script>
        (function () {
            var theme = localStorage.getItem('wafa-theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
            if (localStorage.getItem('wafa-sidebar-collapsed') === 'true') {
                document.documentElement.classList.add('sidebar-collapsed-init');
            }
        })();
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body>
    <div class="app-wrapper" id="app-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <span style="color: var(--color-primary);">WAFA</span><span style="color: var(--color-secondary);">STOCK</span>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="{{ __('messages.nav.dashboard') }}">
                    <span class="nav-icon">📊</span>
                    <span class="nav-label">{{ __('messages.nav.dashboard') }}</span>
                </a>

                <a href="{{ route('stocks.index') }}" class="nav-item {{ request()->routeIs('stocks.*') && !request()->routeIs('stocks.create') ? 'active' : '' }}" title="{{ __('messages.nav.stocks') }}">
                    <span class="nav-icon">📦</span>
                    <span class="nav-label">{{ __('messages.nav.stocks') }}</span>
                </a>

                @if(auth()->user()->role === 'Administrateur')
                    <a href="{{ route('stocks.create') }}" class="nav-item {{ request()->routeIs('stocks.create') ? 'active' : '' }}" title="{{ __('messages.nav.stock_entry') }}">
                        <span class="nav-icon">➕</span>
                        <span class="nav-label">{{ __('messages.nav.stock_entry') }}</span>
                    </a>

                    <a href="{{ route('types.index') }}" class="nav-item {{ request()->routeIs('types.*') ? 'active' : '' }}" title="{{ __('messages.nav.types') }}">
                        <span class="nav-icon">📋</span>
                        <span class="nav-label">{{ __('messages.nav.types') }}</span>
                    </a>

                    <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}" title="{{ __('messages.nav.users') }}">
                        <span class="nav-icon">👥</span>
                        <span class="nav-label">{{ __('messages.nav.users') }}</span>
                    </a>

                    <a href="{{ route('audit-logs.index') }}" class="nav-item {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}" title="{{ __('messages.nav.audit_logs') }}">
                        <span class="nav-icon">🔍</span>
                        <span class="nav-label">{{ __('messages.nav.audit_logs') }}</span>
                    </a>
                @endif
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="btn-icon" id="sidebar-toggle" title="{{ __('messages.common.toggle_sidebar') }}" aria-label="{{ __('messages.common.toggle_sidebar') }}">
                        <svg class="icon-sidebar" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h2 style="margin-bottom:0;">@yield('title')</h2>
                </div>
                <div class="topbar-right">
                    <div class="locale-switcher">
                        <a href="{{ route('locale.switch', 'fr') }}" class="locale-btn {{ app()->getLocale() === 'fr' ? 'active' : '' }}" title="Français">FR</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="locale-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}" title="English">EN</a>
                        <a href="{{ route('locale.switch', 'ar') }}" class="locale-btn {{ app()->getLocale() === 'ar' ? 'active' : '' }}" title="العربية">AR</a>
                    </div>

                    <button type="button" class="btn-icon" id="theme-toggle" title="{{ __('messages.common.dark_mode') }}" aria-label="{{ __('messages.common.dark_mode') }}">
                        <svg class="icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                        <svg class="icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="display:none;">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                    </button>

                    <span>
                        {{ __('messages.common.welcome') }}, <strong>{{ auth()->user()->name }}</strong>
                        <span class="badge badge-primary">{{ __('messages.roles.' . auth()->user()->role) }}</span>
                    </span>
                    <a href="{{ route('logout') }}" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.9rem;">{{ __('messages.common.logout') }}</a>
                </div>
            </header>

            <!-- Page Content -->
            <div class="content-wrapper">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Toast Container -->
    <div id="toast-container"></div>

    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Flash Messages -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.showToast("{{ session('success') }}", 'success');
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.showToast("{{ session('error') }}", 'error');
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
