<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="brand brand-inverse" aria-label="Intercambio de Navidad — inicio">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7"></path>
                        <rect x="2" y="7" width="20" height="5" rx="1"></rect>
                        <path d="M12 7v14"></path>
                        <path d="M12 7S9.5 3 7.5 4.2C5.8 5.2 6.6 7 12 7Z"></path>
                        <path d="M12 7s2.5-4 4.5-2.8C18.2 5.2 17.4 7 12 7Z"></path>
                    </svg>
                </span>
                <span class="brand-name">Intercambio de Navidad</span>
            </a>
            <p>Un sobre, un nombre y una sorpresa para alguien de la familia. Sin líos, sin repetidos y sin que nadie se quede fuera.</p>
        </div>

        <nav class="footer-col" aria-label="Participar">
            <h3>Participar</h3>
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('home') }}#como-funciona">Cómo funciona</a>
            @guest
                <a href="{{ route('register') }}">Crear cuenta</a>
            @endguest
        </nav>

        <nav class="footer-col" aria-label="Sorteo">
            <h3>Sorteo</h3>
            @auth
                <a href="{{ route('dashboard') }}">Mi panel</a>
            @else
                <a href="{{ route('login') }}">Entrar</a>
            @endauth
            <a href="{{ route('home') }}#reglas">Reglas</a>
        </nav>

        <div class="footer-col">
            <h3>Modo de uso</h3>
            <p class="text-sm text-white/60">Apúntate, espera el sorteo y descubre en tu panel a quién te toca regalar.</p>
            <span class="mt-2 text-xs font-semibold tracking-widest text-white/45">ROJO · BLANCO · VERDE</span>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>© {{ now()->year }} Intercambio de Navidad</span>
            <span>Un solo sorteo · Una sola vez</span>
        </div>
    </div>
</footer>
