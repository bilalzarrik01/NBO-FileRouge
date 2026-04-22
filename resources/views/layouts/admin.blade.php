<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#dbd8df">
    <meta name="description" content="@yield('description', 'Admin dashboard for Nador Bus Online operations.')">
    <title>@yield('title', 'Admin Dashboard - '.config('vectalia.brand.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $adminName = auth()->user()->name;
    $initials = collect(preg_split('/\s+/', trim($adminName)))
        ->filter()
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');

    $topNavigation = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
        ['label' => 'Lines', 'route' => 'services', 'pattern' => 'services'],
        ['label' => 'Tickets', 'route' => 'subscriptions', 'pattern' => 'subscriptions*'],
        ['label' => 'Recharge', 'route' => 'appointments', 'pattern' => 'appointments*'],
        ['label' => 'Support', 'route' => 'contact', 'pattern' => 'contact*'],
    ];

    $railNavigation = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Lines', 'route' => 'services', 'pattern' => 'services', 'icon' => 'lines'],
        ['label' => 'Tickets', 'route' => 'subscriptions', 'pattern' => 'subscriptions*', 'icon' => 'tickets'],
        ['label' => 'Recharge', 'route' => 'appointments', 'pattern' => 'appointments*', 'icon' => 'wallet'],
        ['label' => 'Support', 'route' => 'contact', 'pattern' => 'contact*', 'icon' => 'support'],
    ];

    $iconMap = [
        'dashboard' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <rect x="4" y="4" width="7" height="7" rx="2"></rect>
    <rect x="13" y="4" width="7" height="7" rx="2"></rect>
    <rect x="4" y="13" width="7" height="7" rx="2"></rect>
    <rect x="13" y="13" width="7" height="7" rx="2"></rect>
</svg>
SVG,
        'lines' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <path d="M6 18V9a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v9"></path>
    <path d="M8 18h8"></path>
    <path d="M9 7V5"></path>
    <path d="M15 7V5"></path>
    <circle cx="8.5" cy="18" r="1.5"></circle>
    <circle cx="15.5" cy="18" r="1.5"></circle>
</svg>
SVG,
        'tickets' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <path d="M5 8.5A2.5 2.5 0 0 0 7.5 6H18a1 1 0 0 1 1 1v3a2 2 0 0 0 0 4v3a1 1 0 0 1-1 1H7.5A2.5 2.5 0 0 0 5 15.5V8.5Z"></path>
    <path d="M11 8v8"></path>
    <path d="M14 8v2"></path>
    <path d="M14 14v2"></path>
</svg>
SVG,
        'wallet' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <path d="M4 8a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v1"></path>
    <path d="M4 9h15a1 1 0 0 1 1 1v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9Z"></path>
    <circle cx="16" cy="13" r="1.5"></circle>
</svg>
SVG,
        'support' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <path d="M6 17.5A3.5 3.5 0 0 1 2.5 14V8A3.5 3.5 0 0 1 6 4.5h12A3.5 3.5 0 0 1 21.5 8v6a3.5 3.5 0 0 1-3.5 3.5H11l-4.5 3v-3Z"></path>
    <path d="M8 10h8"></path>
    <path d="M8 13h5"></path>
</svg>
SVG,
        'search' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <circle cx="11" cy="11" r="6"></circle>
    <path d="M20 20l-4.2-4.2"></path>
</svg>
SVG,
        'bell' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <path d="M7 10a5 5 0 1 1 10 0v2.8l1.4 2.6A1 1 0 0 1 17.5 17h-11a1 1 0 0 1-.9-1.6L7 12.8V10Z"></path>
    <path d="M10 19a2 2 0 0 0 4 0"></path>
</svg>
SVG,
        'profile' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <circle cx="12" cy="8.5" r="3.5"></circle>
    <path d="M5 19a7 7 0 0 1 14 0"></path>
</svg>
SVG,
        'logout' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true">
    <path d="M10 17l5-5-5-5"></path>
    <path d="M15 12H4"></path>
    <path d="M13 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"></path>
</svg>
SVG,
    ];
@endphp
<body class="admin-page">
    <div class="admin-shell">
        <div class="admin-board">
            <header class="admin-topbar">
                <a class="admin-brand" href="{{ route('admin.dashboard') }}" aria-label="{{ config('vectalia.brand.name') }} admin dashboard">
                    <span class="admin-brand__mark" aria-hidden="true">
                        <img class="admin-brand__logo" src="{{ asset('images/logo/logo.png') }}" alt="">
                    </span>
                    <span class="admin-brand__copy">
                        <strong>{{ config('vectalia.brand.name') }}</strong>
                        <small>Admin control room</small>
                    </span>
                </a>

                <nav class="admin-topnav" aria-label="Admin navigation">
                    @foreach ($topNavigation as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="{{ request()->routeIs($item['pattern']) ? 'is-active' : '' }}"
                            @if (request()->routeIs($item['pattern'])) aria-current="page" @endif
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="admin-topbar__actions">
                    <a class="admin-icon-button" href="{{ route('services') }}" aria-label="Open lines view">
                        {!! $iconMap['search'] !!}
                    </a>
                    <a class="admin-icon-button" href="{{ route('contact') }}" aria-label="Open support center">
                        {!! $iconMap['bell'] !!}
                    </a>
                    <a class="admin-userchip" href="{{ route('profile.edit') }}">
                        <span class="admin-userchip__avatar">{{ $initials ?: 'AD' }}</span>
                        <span class="admin-userchip__meta">
                            <strong>{{ $adminName }}</strong>
                            <small>Admin access</small>
                        </span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="admin-icon-button" type="submit" aria-label="Log out">
                            {!! $iconMap['logout'] !!}
                        </button>
                    </form>
                </div>
            </header>

            <div class="admin-workspace">
                <aside class="admin-rail" aria-label="Admin quick actions">
                    <div class="admin-rail__group">
                        @foreach ($railNavigation as $item)
                            <a
                                class="admin-rail__link {{ request()->routeIs($item['pattern']) ? 'is-active' : '' }}"
                                href="{{ route($item['route']) }}"
                                aria-label="{{ $item['label'] }}"
                                @if (request()->routeIs($item['pattern'])) aria-current="page" @endif
                            >
                                {!! $iconMap[$item['icon']] !!}
                            </a>
                        @endforeach
                    </div>

                    <div class="admin-rail__group">
                        <a class="admin-rail__link" href="{{ route('profile.edit') }}" aria-label="Profile">
                            {!! $iconMap['profile'] !!}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="admin-rail__link" type="submit" aria-label="Log out">
                                {!! $iconMap['logout'] !!}
                            </button>
                        </form>
                    </div>
                </aside>

                <main class="admin-main">
                    @yield('content')
                </main>
            </div>
        </div>

        <footer class="admin-footer">
            <span>Admin monitoring surface for tickets, recharge, support, and network operations.</span>
            <div class="admin-footer__links">
                <a href="{{ route('home') }}">Public home</a>
                <a href="{{ route('faq') }}">FAQ</a>
                <a href="{{ route('profile.edit') }}">Profile</a>
            </div>
        </footer>
    </div>
</body>
</html>
