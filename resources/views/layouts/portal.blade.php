<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2f3442">
    <meta name="description" content="@yield('description', config('vectalia.brand.description'))">
    <title>@yield('title', config('vectalia.brand.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $portal = $portal ?? config('vectalia');
@endphp
<body class="landing-page">
    <div class="page-shell">
        <header class="site-header">
            <div class="site-header__bar">
                <a class="brand" href="{{ route('home') }}" aria-label="{{ $portal['brand']['name'] }} home">
                    <span class="brand__logo-wrap" aria-hidden="true">
                        <img class="brand__logo" src="{{ asset('images/logo/logo.png') }}" alt="">
                    </span>
                    <span class="brand__copy">
                        <strong>{{ $portal['brand']['name'] }}</strong>
                        <small>{{ $portal['brand']['tagline'] }}</small>
                    </span>
                </a>

                <nav class="site-nav" aria-label="Primary navigation">
                    @foreach ($portal['nav'] as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="{{ request()->routeIs($item['route']) ? 'is-active' : '' }}"
                            @if (request()->routeIs($item['route'])) aria-current="page" @endif
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="header-actions">
                    <a class="header-phone" href="{{ $portal['contact']['phone_href'] }}">
                        <span class="header-phone__dot" aria-hidden="true"></span>
                        <span>{{ $portal['contact']['phone_display'] }}</span>
                    </a>
                    @if (auth()->user()?->isAdmin())
                        <a class="button button--ghost" href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <a class="button button--ghost" href="{{ route('profile.edit') }}">Profile</a>
                    <a class="button button--ghost" href="{{ route('faq') }}">FAQ</a>
                    <a class="button button--primary" href="{{ route('appointments') }}">Recharge</a>
                </div>
            </div>
        </header>

        <main class="page">
            @yield('content')
        </main>

        <footer class="site-footer" id="contact">
            <div class="site-footer__inner">
                <div class="site-footer__brand">
                    <a class="brand brand--footer" href="{{ route('home') }}" aria-label="{{ $portal['brand']['name'] }} home">
                        <span class="brand__logo-wrap" aria-hidden="true">
                            <img class="brand__logo" src="{{ asset('images/logo/logo.png') }}" alt="">
                        </span>
                        <span class="brand__copy">
                            <strong>{{ $portal['brand']['name'] }}</strong>
                            <small>{{ $portal['brand']['tagline'] }}</small>
                        </span>
                    </a>
                    <p>
                        Official portal data for tickets, recharge, appointments,
                        contact, and service information across Nador.
                    </p>
                </div>

                <div class="site-footer__group">
                    <p class="footer-label">Platform</p>
                    <div class="footer-links">
                        @foreach ($portal['nav'] as $item)
                            <a href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="site-footer__group">
                    <p class="footer-label">Contact</p>
                    <div class="footer-links">
                        <a href="{{ $portal['contact']['email_href'] }}">{{ $portal['contact']['email'] }}</a>
                        <a href="{{ $portal['contact']['phone_href'] }}">{{ $portal['contact']['phone_display'] }}</a>
                        <span>{{ $portal['contact']['address'] }}</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
