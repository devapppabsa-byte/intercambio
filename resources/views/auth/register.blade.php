@extends('layouts.guest')

@section('title', 'Crear cuenta')

@section('content')
    <div class="container">
        <div class="auth-shell">
            <aside class="auth-intro">
                <span class="lamp lamp-gold lamp-pulse" aria-hidden="true"></span>
                <div>
                    <h1>Apúntate al intercambio.</h1>
                    <p>Con tu cuenta entras en el sorteo de la familia. Cuando estemos todos, repartimos los nombres y cada uno sabrá a quién le toca regalar.</p>
                </div>
                <p class="auth-note">Tus gustos viajan en el sobre</p>
            </aside>

            <div class="auth-form">
                <h2>Crea tu cuenta</h2>
                <p class="auth-links">¿Ya estás apuntado? <a href="{{ route('login') }}">Bienvenido de nuevo</a></p>

                @include('partials.errors')

                <form class="form-grid" method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="field">
                        <label for="name">Nombre</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name">
                    </div>

                    <div class="field">
                        <label for="email">Correo electrónico</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                    </div>

                    <div class="field">
                        <label for="password">Contraseña</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password">
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Confirmar contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                    </div>

                    <div class="form-section">
                        <p class="form-section-title">Preferencias de regalo</p>
                        <p class="form-help">Solo lo verá tu amigo invisible.</p>
                    </div>

                    <div class="field">
                        <label for="gift_ideas">¿Qué te gustaría recibir?</label>
                        <textarea id="gift_ideas" name="gift_ideas" rows="3" required placeholder="Un libro, una bufanda, una tarde de cine...">{{ old('gift_ideas') }}</textarea>
                    </div>

                    <div class="field">
                        <label for="gift_size">Talla o medidas (opcional)</label>
                        <input id="gift_size" name="gift_size" type="text" value="{{ old('gift_size') }}" placeholder="M, 42, 1.70 m...">
                    </div>

                    <div class="field">
                        <label for="gift_style">Colores o estilos favoritos (opcional)</label>
                        <input id="gift_style" name="gift_style" type="text" value="{{ old('gift_style') }}" placeholder="Azul, tonos cálidos, minimalista...">
                    </div>

                    <div class="field">
                        <label for="gift_notes">Nota para tu amigo invisible (opcional)</label>
                        <textarea id="gift_notes" name="gift_notes" rows="3" placeholder="Algo que le ayude a acertar: lo que coleccionas, lo que te gusta o lo que prefieres evitar...">{{ old('gift_notes') }}</textarea>
                    </div>

                    <button class="btn btn-primary btn-block btn-lg" type="submit">Crear cuenta</button>
                </form>
            </div>
        </div>
    </div>
@endsection
