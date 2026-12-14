@extends('layouts.app')

@section('title', 'Log in | MyFoodshare')

@section('content')
@include('partials.foodshare-account-header')

<main class="mf-wrap mf-login">
    <form action="{{ route('login') }}" method="POST" class="mf-login-form" aria-labelledby="login-title">
        @csrf
        <h1 id="login-title">Log in</h1>
        <p>Access your MyFoodshare dashboard.</p>

        @if (session('error'))
            <div class="mf-login-error" role="alert">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="mf-login-success" role="status">{{ session('success') }}</div>
        @endif

        <div class="mf-login-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mf-field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="mf-login-field">
            <label for="password">Password</label>
            <div class="mf-password">
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" id="password-visibility" aria-controls="password" hidden>Show</button>
            </div>
            @error('password')
                <p id="password-error" class="mf-field-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="mf-remember">
            <input id="remember" name="remember" type="checkbox" @checked(old('remember'))>
            Remember me
        </label>
        <button type="submit" class="mf-button mf-button-dark">Log in</button>

        <div class="mf-login-register">
            <a href="{{ route('register.restaurant') }}">Register a restaurant</a>
            <a href="{{ route('register.recipient') }}">Register as a recipient</a>
        </div>
    </form>

    <figure class="mf-login-photo">
        <img src="{{ asset('images/foodshare/handoff.webp') }}" alt="Passing a boxed meal across a restaurant counter" width="1440" height="960">
    </figure>
</main>

<script>
    const password = document.getElementById('password');
    const visibilityButton = document.getElementById('password-visibility');
    visibilityButton.hidden = false;
    visibilityButton.addEventListener('click', () => {
        const reveal = password.type === 'password';
        password.type = reveal ? 'text' : 'password';
        visibilityButton.textContent = reveal ? 'Hide' : 'Show';
    });

    fetch(@json(route('auth.check')), {
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    }).then(response => response.json()).then(data => {
        if (data.authenticated) window.location.assign(data.redirect_url || @json(route('dashboard')));
    }).catch(() => {});
</script>
@endsection
