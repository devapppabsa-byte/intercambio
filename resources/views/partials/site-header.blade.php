<header class="site-header">
    <div class="container nav">
        @include('partials.brand')

        <nav class="nav-links" aria-label="Navegación principal">
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('home') }}#como-funciona">Cómo funciona</a>
            @auth
                <a href="{{ route('dashboard') }}">Mi panel</a>
                <span class="hidden text-sm font-semibold text-gold-soft lg:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="nav-cta">
                    @csrf
                    <button class="btn btn-ghost btn-sm" type="submit">Salir</button>
                </form>
            @else
                <a href="{{ route('login') }}">Entrar</a>
                <a class="btn btn-primary nav-cta" href="{{ route('register') }}">Crear cuenta</a>
            @endauth
        </nav>

        <button class="nav-toggle" type="button" aria-controls="mobile-menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="ornament" aria-hidden="true">
                <span class="ornament-lines">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </span>
        </button>
    </div>

    <div class="mobile-menu" id="mobile-menu" hidden>
        <nav aria-label="Navegación móvil">
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('home') }}#como-funciona">Cómo funciona</a>
            @auth
                <a href="{{ route('dashboard') }}">Mi panel</a>
            @else
                <a href="{{ route('login') }}">Entrar</a>
            @endauth
        </nav>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost btn-block" type="submit">Salir</button>
            </form>
        @else
            <a class="btn btn-primary btn-block" href="{{ route('register') }}">Crear cuenta</a>
        @endauth
    </div>
</header>
