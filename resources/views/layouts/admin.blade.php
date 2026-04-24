<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#cfcfcf">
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

    $navigation = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Bus Lines', 'route' => 'services', 'pattern' => 'services', 'icon' => 'mentors'],
        ['label' => 'Passengers', 'route' => 'subscriptions', 'pattern' => 'subscriptions*', 'icon' => 'students'],
        ['label' => 'Reports', 'route' => 'appointments', 'pattern' => 'appointments*', 'icon' => 'analytics', 'chevron' => true],
        ['label' => 'Tickets', 'route' => 'faq', 'pattern' => 'faq', 'icon' => 'courses', 'chevron' => true],
        ['label' => 'Support', 'route' => 'admin.support-requests.index', 'pattern' => 'admin.support-requests*', 'icon' => 'forum'],
    ];

    $utilityNavigation = [
        ['label' => 'Settings', 'route' => 'profile.edit', 'icon' => 'settings'],
        ['label' => 'Help Center', 'route' => 'faq', 'icon' => 'help'],
    ];

    $iconMap = [
        'dashboard' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 11.5 12 5l7 6.5V19a1 1 0 0 1-1 1h-4v-5h-4v5H6a1 1 0 0 1-1-1v-7.5Z"></path></svg>
SVG,
        'mentors' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"></path><path d="M2.8 19a5.2 5.2 0 0 1 10.4 0"></path><path d="M16 9h4"></path><path d="M16 13h4"></path><path d="M16 17h3"></path></svg>
SVG,
        'students' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 8.5 9-4 9 4-9 4-9-4Z"></path><path d="M7 11v4.5c0 1.4 2.2 2.5 5 2.5s5-1.1 5-2.5V11"></path></svg>
SVG,
        'analytics' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19V9"></path><path d="M10 19V5"></path><path d="M15 19v-7"></path><path d="M20 19V8"></path></svg>
SVG,
        'courses' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7a2 2 0 0 1 2-2h14v14H6a2 2 0 0 1-2-2V7Z"></path><path d="M8 5v14"></path><path d="M11 9h6"></path></svg>
SVG,
        'forum' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 16.5H6A3.5 3.5 0 0 1 2.5 13V8A3.5 3.5 0 0 1 6 4.5h9A3.5 3.5 0 0 1 18.5 8v5a3.5 3.5 0 0 1-3.5 3.5h-3.5L7 20v-3.5Z"></path><path d="M8 9h5"></path><path d="M8 12h7"></path></svg>
SVG,
        'settings' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"></path><path d="M19 13.5v-3l-2-.4a7.2 7.2 0 0 0-.8-1.9l1.1-1.7-2.1-2.1-1.7 1.1c-.6-.3-1.2-.6-1.9-.8L11.2 3h-3l-.4 2c-.7.2-1.3.4-1.9.8L4.2 4.7 2.1 6.8l1.1 1.7c-.3.6-.6 1.2-.8 1.9l-2 .4v3l2 .4c.2.7.4 1.3.8 1.9l-1.1 1.7 2.1 2.1 1.7-1.1c.6.3 1.2.6 1.9.8l.4 2h3l.4-2c.7-.2 1.3-.4 1.9-.8l1.7 1.1 2.1-2.1-1.1-1.7c.3-.6.6-1.2.8-1.9l2-.4Z"></path></svg>
SVG,
        'help' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 18v-6a7 7 0 0 1 14 0v6"></path><path d="M5 14h3v6H7a2 2 0 0 1-2-2v-4Z"></path><path d="M16 14h3v4a2 2 0 0 1-2 2h-1v-6Z"></path></svg>
SVG,
        'logout' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5"></path><path d="M15 12H4"></path><path d="M13 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"></path></svg>
SVG,
        'search' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="M20 20l-4.2-4.2"></path></svg>
SVG,
        'bell' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10a5 5 0 1 1 10 0v3l1.2 2.2A1 1 0 0 1 17.3 17H6.7a1 1 0 0 1-.9-1.8L7 13v-3Z"></path><path d="M10 19a2 2 0 0 0 4 0"></path></svg>
SVG,
        'chevron' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8 10 4 4 4-4"></path></svg>
SVG,
    ];
@endphp
<body class="admin-page">
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Admin navigation">
            <div>
                <a class="admin-brand" href="{{ route('admin.dashboard') }}">NBO</a>

                <nav class="admin-menu">
                    @foreach ($navigation as $item)
                        <a
                            class="admin-menu__link {{ request()->routeIs($item['pattern']) ? 'is-active' : '' }}"
                            href="{{ route($item['route']) }}"
                            @if (request()->routeIs($item['pattern'])) aria-current="page" @endif
                        >
                            <span class="admin-menu__icon">{!! $iconMap[$item['icon']] !!}</span>
                            <span>{{ $item['label'] }}</span>
                            @if (! empty($item['chevron']))
                                <span class="admin-menu__chevron">{!! $iconMap['chevron'] !!}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="admin-sidebar__lower">
                <article class="admin-upgrade">
                    <h2>NBO Control</h2>
                    <p>Manage routes, payments, tickets, and rider support</p>
                    <a href="{{ route('services') }}">Open</a>
                </article>

                <nav class="admin-menu admin-menu--utility">
                    @foreach ($utilityNavigation as $item)
                        <a class="admin-menu__link" href="{{ route($item['route']) }}">
                            <span class="admin-menu__icon">{!! $iconMap[$item['icon']] !!}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="admin-menu__link admin-menu__button" type="submit">
                            <span class="admin-menu__icon">{!! $iconMap['logout'] !!}</span>
                            <span>Log out</span>
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <h1>@yield('admin_heading', 'Dashboard')</h1>

                <div class="admin-topbar__actions">
                    <label class="admin-search">
                        {!! $iconMap['search'] !!}
                        <input type="search" placeholder="Search..." aria-label="Search dashboard">
                    </label>

                    <a class="admin-icon-button" href="{{ route('admin.support-requests.index') }}" aria-label="Support requests">
                        {!! $iconMap['bell'] !!}
                    </a>

                    <a class="admin-avatar" href="{{ route('profile.edit') }}" aria-label="{{ $adminName }}">
                        <span>{{ $initials ?: 'AD' }}</span>
                    </a>
                </div>
            </header>

            @yield('content')
        </main>
    </div>
</body>
</html>
