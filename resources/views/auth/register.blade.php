<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign Up - Nador Bus Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="showcase-auth-page">
    <main class="showcase-auth">
        <section class="showcase-auth__frame">
            <div class="showcase-auth__left">
                <img src="{{ asset('images/hero/bus-road.jpg') }}" alt="Nador Bus road service">
                <div class="showcase-auth__left-overlay"></div>
                <div class="showcase-auth__left-copy">
                    <p>Nador Bus Online</p>
                    <h1>Create your rider profile and unlock the full portal.</h1>
                    <span>Registration gives secure access to tickets, appointments, recharges, and support.</span>
                </div>
            </div>

            <div class="showcase-auth__right">
                <a class="showcase-auth__home" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="">
                    <span>Nador Bus Online</span>
                </a>

                <div class="showcase-auth__tabs">
                    <a href="{{ route('login') }}">Sign in</a>
                    <a class="is-active" href="{{ route('register') }}">Sign up</a>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="showcase-auth__form">
                    @csrf

                    <label class="showcase-auth__field">
                        <span>Username</span>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                    </label>
                    @error('name')
                        <p class="showcase-auth__error">{{ $message }}</p>
                    @enderror

                    <label class="showcase-auth__field">
                        <span>Email address</span>
                        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                    </label>
                    @error('email')
                        <p class="showcase-auth__error">{{ $message }}</p>
                    @enderror

                    <label class="showcase-auth__field">
                        <span>Password</span>
                        <input type="password" name="password" required autocomplete="new-password">
                    </label>
                    @error('password')
                        <p class="showcase-auth__error">{{ $message }}</p>
                    @enderror

                    <label class="showcase-auth__field">
                        <span>Confirm password</span>
                        <input type="password" name="password_confirmation" required autocomplete="new-password">
                    </label>
                    @error('password_confirmation')
                        <p class="showcase-auth__error">{{ $message }}</p>
                    @enderror

                    <label class="showcase-auth__remember">
                        <input type="checkbox" required>
                        <span>I agree to the access conditions.</span>
                    </label>

                    <button type="submit" class="showcase-auth__submit">Register</button>

                    <div class="showcase-auth__foot">
                        <a href="{{ route('login') }}">Already registered?</a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
