@extends('layouts.guest')

@section('title', 'Entrar')

@section('content')
    <div class="container">
        <div class="auth-shell">
            <aside class="auth-intro">
                <span class="lamp lamp-gold lamp-pulse" aria-hidden="true"></span>
                <div>
                    <h1>Tu sorpresa te está esperando.</h1>
                    <p>Entra con tu correo y descubre a quién te toca regalar. Nadie más verá tu nombre.</p>
                </div>
                <p class="auth-note">Tu amigo invisible, solo para ti</p>
            </aside>

            <div class="auth-form">
                <h2>Bienvenido de nuevo</h2>
                <p class="auth-links">¿Todavía no estás apuntado? <a href="{{ route('register') }}">Crea tu cuenta</a></p>

                @include('partials.errors')

                <form class="form-grid" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="field">
                        <label for="email">Correo electrónico</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                    </div>

                    <div class="field">
                        <label for="password">Contraseña</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password">
                    </div>

                    <label class="remember">
                        <input type="checkbox" name="remember" value="1">
                        Recordarme en este dispositivo
                    </label>

                    <button class="btn btn-primary btn-block btn-lg" type="submit">Entrar en mi cuenta</button>
                </form>
            </div>
        </div>
    </div>
@endsection
