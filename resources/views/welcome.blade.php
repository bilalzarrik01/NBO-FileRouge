<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <meta
        name="description"
        content="Nador Bus Online - secure digital access to tickets, recharge, schedules, and support."
    >
    <title>Nador Bus Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $requestedTab = request()->query('auth');
    $requestedTab = in_array($requestedTab, ['login', 'register'], true) ? $requestedTab : null;
    $initialTab = old('name') || old('password_confirmation') ? 'register' : ($requestedTab ?? 'login');
    $panelOpen = $errors->any() || session('status') || $requestedTab !== null;
    $authUser = auth()->user();
    $userParts = collect(preg_split('/\s+/', trim($authUser?->name ?? '')))
        ->filter();
    $userFirstName = $userParts->first() ?? ($authUser?->name ?? 'Guest');
    $userInitials = $userParts
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
    $portal = config('vectalia');
    $galleryImages = collect(glob(public_path('images/*/*.{jpg,jpeg,png,webp,avif}'), GLOB_BRACE))
        ->map(function ($filePath) {
            $relative = str_replace('\\', '/', str_replace(public_path() . DIRECTORY_SEPARATOR, '', $filePath));
            $segments = explode('/', $relative);
            $folder = $segments[1] ?? 'gallery';
            $filename = pathinfo($filePath, PATHINFO_FILENAME);
            $cleanName = ucwords(str_replace(['-', '_'], ' ', $filename));
            $folderLabel = ucwords(str_replace(['-', '_'], ' ', $folder));

            return [
                'src' => asset($relative),
                'title' => $cleanName,
                'tag' => $folderLabel,
            ];
        })
        ->values();
@endphp
<body class="landing-page entry-page">
    <main class="entry" x-data="{ open: {{ $panelOpen ? 'true' : 'false' }}, tab: '{{ $initialTab }}' }">
        <section class="hero-stage">
            <video class="entry__video" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
                <source src="{{ asset('video.mp4') }}" type="video/mp4">
            </video>
            <div class="entry__veil" aria-hidden="true"></div>

            <div class="entry__frame">
                <header class="entry__nav">
                    <a class="entry__brand" href="{{ route('home') }}">
                        <img src="{{ asset('images/logo/logo.png') }}" alt="">
                        <span>Nador Bus Online</span>
                    </a>

                    <nav class="entry__links" aria-label="Main">
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('services') }}">Services</a>
                        <a href="{{ route('contact') }}">Contact</a>
                    </nav>

                    <div class="entry__top-auth">
                        @auth
                            <div class="entry__userbar">
                                <a class="entry__userchip" href="{{ route('profile.edit') }}">
                                    <span class="entry__userchip-avatar">{{ $userInitials ?: 'NB' }}</span>
                                    <span class="entry__userchip-copy">
                                        <strong>{{ $userFirstName }}</strong>
                                        <small>{{ auth()->user()->isAdmin() ? 'Admin access' : 'Account settings' }}</small>
                                    </span>
                                </a>

                                <div class="entry__auth-links">
                                    @if (auth()->user()->isAdmin())
                                        <a class="entry__pill entry__pill--primary" href="{{ route('admin.dashboard') }}">Dashboard</a>
                                    @endif
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="entry__pill entry__pill--ghost entry__pill--logout" type="submit">Log out</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <button class="entry__pill entry__pill--ghost" type="button" @click="open = true; tab = 'login'">Login</button>
                            <button class="entry__pill entry__pill--primary" type="button" @click="open = true; tab = 'register'">Sign up</button>
                        @endauth
                    </div>
                </header>

                <div class="entry__content">
                    <div class="entry__copy">
                        <p>Nador premium mobility</p>
                        <h1>Smart transport access for Grand Nador.</h1>
                        <span>
                            View the main service information from this homepage.
                            To enter any portal area, authentication is required.
                        </span>

                        <div class="entry__stats">
                            <article>
                                <strong>11</strong>
                                <small>Communes connected</small>
                            </article>
                            <article>
                                <strong>22</strong>
                                <small>Urban and regional lines</small>
                            </article>
                            <article>
                                <strong>150</strong>
                                <small>Fleet rollout target</small>
                            </article>
                        </div>
                    </div>

                    <aside class="entry__panel" :class="{ 'is-open': open }" @click="if (!open) open = true">
                        <div class="entry__panel-header">
                            <button
                                type="button"
                                :class="{ 'is-active': tab === 'login' }"
                                @click.stop="open = true; tab = 'login'"
                            >
                                Login
                            </button>
                            <button
                                type="button"
                                :class="{ 'is-active': tab === 'register' }"
                                @click.stop="open = true; tab = 'register'"
                            >
                                Sign up
                            </button>
                        </div>

                        @auth
                            <div class="entry__auth-state">
                                <p>You are connected as <strong>{{ auth()->user()->name }}</strong>.</p>
                                <a class="entry__panel-btn" href="{{ route('services') }}">Enter services</a>
                            </div>
                        @else
                            <p class="entry__panel-note" x-show="!open" x-cloak>
                                Click this panel to open the secure form.
                            </p>

                            <div class="entry__forms" x-show="open" x-cloak>
                                <form method="POST" action="{{ route('login.store') }}" x-show="tab === 'login'" @click.stop>
                                    @csrf
                                    <label>
                                        <span>Email address</span>
                                        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                                    </label>
                                    <label>
                                        <span>Password</span>
                                        <input type="password" name="password" required autocomplete="current-password">
                                    </label>
                                    <label class="entry__check">
                                        <input type="checkbox" name="remember">
                                        <span>Remember me</span>
                                    </label>
                                    @if ($errors->any())
                                        <p class="entry__error">{{ $errors->first() }}</p>
                                    @endif
                                    <button class="entry__panel-btn" type="submit">Login</button>
                                </form>

                                <form method="POST" action="{{ route('register.store') }}" x-show="tab === 'register'" @click.stop>
                                    @csrf
                                    <label>
                                        <span>Username</span>
                                        <input type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
                                    </label>
                                    <label>
                                        <span>Email address</span>
                                        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                                    </label>
                                    <label>
                                        <span>Password</span>
                                        <input type="password" name="password" required autocomplete="new-password">
                                    </label>
                                    <label>
                                        <span>Confirm password</span>
                                        <input type="password" name="password_confirmation" required autocomplete="new-password">
                                    </label>
                                    @if ($errors->any())
                                        <p class="entry__error">{{ $errors->first() }}</p>
                                    @endif
                                    <button class="entry__panel-btn" type="submit">Register</button>
                                </form>
                            </div>
                        @endauth
                    </aside>
                </div>
            </div>
        </section>

        <div class="after-hero">
            <div class="sea-wave" aria-hidden="true"></div>

            <section class="sea-overview">
                <div class="sea-overview__media reveal reveal--left">
                    <article class="sea-photo sea-photo--a">
                        <img src="{{ asset('images/gallery/bus-front.jpg') }}" alt="Bus fleet">
                    </article>
                    <article class="sea-photo sea-photo--b">
                        <img src="{{ asset('images/gallery/bus-side.jpg') }}" alt="Regional line bus">
                    </article>
                    <article class="sea-photo sea-photo--c">
                        <img src="{{ asset('images/gallery/bus-interior.jpg') }}" alt="Interior comfort">
                    </article>
                    <div class="sea-badge">
                        <strong>22+</strong>
                        <span>active lines</span>
                    </div>
                </div>

                <div class="sea-overview__copy reveal reveal--right">
                    <p class="sea-eyebrow">Main service info</p>
                    <h2>Plan and reserve your route in one smooth flow.</h2>
                    <span>
                        Check lines, compare destinations, and prepare your ticket before you travel.
                        The platform is designed for students, workers, and daily riders across Grand Nador.
                    </span>
                    <ul>
                        <li>Digital ticketing and secure account access</li>
                        <li>Live route visibility with station coverage</li>
                        <li>Recharge and support from a single portal</li>
                    </ul>
                    <a href="{{ route('services') }}" class="sea-button">Explore services</a>
                </div>
            </section>

            <section class="sea-strip reveal reveal--left">
                <article>
                    <strong>Urban mobility</strong>
                    <span>Fast access to city lines and transfer points.</span>
                </article>
                <article>
                    <strong>Route clarity</strong>
                    <span>Stops, destinations, and trip logic in one place.</span>
                </article>
                <article>
                    <strong>Secure checkout</strong>
                    <span>Protected login and online payment process.</span>
                </article>
                <article>
                    <strong>Reliable support</strong>
                    <span>Contact and follow-up channel for all riders.</span>
                </article>
            </section>

            <section class="sea-cards">
                <header class="sea-cards__header reveal reveal--right">
                    <p class="sea-eyebrow">Select a service</p>
                    <h3>Choose the transport option that fits your trip.</h3>
                    <a href="{{ route('services') }}">View all</a>
                </header>
                <div class="sea-cards__grid">
                    <article class="sea-service-card reveal reveal--left">
                        <img src="{{ asset('images/services/ticket-machine.jpg') }}" alt="Ticket purchase">
                        <div>
                            <strong>Buy tickets</strong>
                            <span>Pick a line, select stops, and get your digital pass.</span>
                        </div>
                    </article>
                    <article class="sea-service-card reveal reveal--right">
                        <img src="{{ asset('images/services/verification-qr.jpg') }}" alt="QR validation">
                        <div>
                            <strong>Validate QR</strong>
                            <span>Quick control-ready ticket view from your account.</span>
                        </div>
                    </article>
                    <article class="sea-service-card reveal reveal--left">
                        <img src="{{ asset('images/services/contact-support.jpg') }}" alt="Customer support">
                        <div>
                            <strong>Support center</strong>
                            <span>Submit a request and track status online.</span>
                        </div>
                    </article>
                </div>
            </section>

            <section class="landing-story">
                <div class="landing-story__image reveal reveal--left">
                    <img src="{{ asset('images/gallery/bus-interior.jpg') }}" alt="Nador Bus Online passenger experience">
                    <div class="landing-story__label">
                        <strong>150+</strong>
                        <span>fleet rollout target</span>
                    </div>
                </div>

                <div class="landing-story__content reveal reveal--right">
                    <p class="sea-eyebrow">Nador Bus Online</p>
                    <h3>What is Nador Bus Online?</h3>
                    <span>
                        A digital transport portal built for Grand Nador riders. Users can check
                        lines, buy tickets, recharge transport cards, and send support requests
                        from one secure account.
                    </span>
                    <div class="landing-story__actions">
                        <a href="{{ route('services') }}">Explore services</a>
                        <a href="{{ route('contact') }}">Contact support</a>
                    </div>
                </div>

                <div class="landing-story__benefits reveal reveal--left">
                    <article>
                        <strong>Online tickets</strong>
                        <span>Choose a line, select stops, and confirm payment before travel.</span>
                    </article>
                    <article>
                        <strong>Card recharge</strong>
                        <span>Top up a transport card and keep a digital recharge receipt.</span>
                    </article>
                    <article>
                        <strong>Support follow-up</strong>
                        <span>Send complaints or questions and keep a clear request reference.</span>
                    </article>
                </div>
            </section>

            <footer class="glass-footer glass-footer--light reveal reveal--right">
                <div>
                    <strong>Contact</strong>
                    <span>{{ $portal['contact']['address'] }}</span>
                </div>
                <div>
                    <strong>Email</strong>
                    <a href="{{ $portal['contact']['email_href'] }}">{{ $portal['contact']['email'] }}</a>
                </div>
                <div>
                    <strong>Phone</strong>
                    <a href="{{ $portal['contact']['phone_href'] }}">{{ $portal['contact']['phone_display'] }}</a>
                </div>
            </footer>
        </div>
    </main>
</body>
</html>
