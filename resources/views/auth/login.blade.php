<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Nador Bus Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="showcase-auth-page">
    <main class="showcase-auth">
        <section class="showcase-auth__frame">
            <div class="showcase-auth__left">
                <img src="{{ asset('images/gallery/bus-front.jpg') }}" alt="Nador Bus fleet">
                <div class="showcase-auth__left-overlay"></div>
                <div class="showcase-auth__left-copy">
                    <p>Nador Bus Online</p>
                    <h1>Premium access to the urban mobility portal.</h1>
                    <span>Sign in to purchase tickets, recharge your card, and manage all transport services.</span>
                </div>
            </div>

            <div class="showcase-auth__right">
                <a class="showcase-auth__home" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="">
                    <span>Nador Bus Online</span>
                </a>

                <div class="showcase-auth__tabs">
                    <a class="is-active" href="{{ route('login') }}">Sign in</a>
                    <a href="{{ route('register') }}">Sign up</a>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="showcase-auth__form">
                    @csrf

                    @if (session('status'))
                        <div class="showcase-auth__status">{{ session('status') }}</div>
                    @endif

                    <label class="showcase-auth__field">
                        <span>Email address</span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    </label>
                    @error('email')
                        <p class="showcase-auth__error">{{ $message }}</p>
                    @enderror

                    <label class="showcase-auth__field">
                        <span>Password</span>
                        <input type="password" name="password" required autocomplete="current-password">
                    </label>
                    @error('password')
                        <p class="showcase-auth__error">{{ $message }}</p>
                    @enderror

                    <label class="showcase-auth__remember">
                        <input type="checkbox" name="remember">
                        <span>Remember this device</span>
                    </label>

                    <button type="submit" class="showcase-auth__submit">Login</button>

                    <div class="showcase-auth__foot">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">Forgot password?</a>
                        @endif
                        <a href="{{ route('register') }}">Create an account</a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
