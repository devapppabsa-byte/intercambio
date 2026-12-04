@extends('layouts.guest')

@section('title', 'Intercambio de Navidad en familia — Sorteo de regalos')

@section('content')
    <section class="hero">
        <div class="hero-festoon" aria-hidden="true">
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
            <span class="bulb"></span>
        </div>

        <div class="container hero-grid">
            <div class="hero-copy reveal">
                <h1>Un nombre en el sobre.<br><span class="hl">Una sonrisa</span> asegurada.</h1>

                <p class="lede">Este año nos regalamos en familia, sin líos ni listas interminables. Te apuntas, hacemos el sorteo y descubres a quién te toca sorprender.</p>

                <div class="hero-cta">
                    @auth
                        <a class="btn btn-primary btn-lg" href="{{ route('dashboard') }}">Ir a mi panel</a>
                    @else
                        <a class="btn btn-primary btn-lg" href="{{ route('register') }}">Crea tu cuenta</a>
                    @endauth
                    <a class="btn btn-ghost btn-lg" href="#como-funciona">Cómo funciona</a>
                </div>

                <p class="hero-note"><span class="lamp lamp-green"></span>Nadie se regala a sí mismo · Todos regalan y reciben · Un solo sorteo</p>
            </div>

            <div class="scene reveal" aria-hidden="true">
                <div class="scene-glow"></div>
                <svg class="scene-svg" viewBox="0 0 500 470" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Un sobre sellado con cera, listo para el intercambio">
                    <defs>
                        <linearGradient id="envBack" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#f4e8d2"/>
                            <stop offset="1" stop-color="#e3d0ac"/>
                        </linearGradient>
                        <linearGradient id="envFront" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#fffaf0"/>
                            <stop offset="1" stop-color="#ecdcc0"/>
                        </linearGradient>
                        <linearGradient id="letter" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#fffdf8"/>
                            <stop offset="1" stop-color="#f6ecd8"/>
                        </linearGradient>
                        <linearGradient id="wax" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#d21f3c"/>
                            <stop offset="1" stop-color="#8c0c23"/>
                        </linearGradient>
                        <radialGradient id="halo" cx="0.5" cy="0.42" r="0.55">
                            <stop offset="0" stop-color="#e7c98c" stop-opacity="0.5"/>
                            <stop offset="1" stop-color="#e7c98c" stop-opacity="0"/>
                        </radialGradient>
                        <filter id="soft" x="-40%" y="-40%" width="180%" height="180%">
                            <feDropShadow dx="0" dy="20" stdDeviation="20" flood-color="#04120b" flood-opacity="0.45"/>
                        </filter>
                        <filter id="sealDrop" x="-50%" y="-50%" width="200%" height="200%">
                            <feDropShadow dx="0" dy="8" stdDeviation="7" flood-color="#5c071a" flood-opacity="0.5"/>
                        </filter>
                    </defs>

                    <circle cx="250" cy="222" r="230" fill="url(#halo)"/>

                    <g stroke="#2f8a5b" stroke-width="3" stroke-linecap="round" opacity="0.85">
                        <path d="M70 374 C108 332 138 308 176 288" fill="none"/>
                        <path d="M88 356 l-20 -8"/>
                        <path d="M90 352 l-6 -22"/>
                        <path d="M106 340 l-20 -8"/>
                        <path d="M108 336 l-6 -22"/>
                        <path d="M124 324 l-20 -8"/>
                        <path d="M126 320 l-6 -22"/>
                        <path d="M142 310 l-20 -8"/>
                        <path d="M144 306 l-6 -22"/>
                        <path d="M160 296 l-18 -8"/>
                        <path d="M162 292 l-4 -20"/>
                    </g>
                    <g fill="#b0122f">
                        <circle cx="84" cy="338" r="4.5"/>
                        <circle cx="102" cy="324" r="4.5"/>
                        <circle cx="120" cy="310" r="4.5"/>
                    </g>

                    <rect x="108" y="196" width="284" height="188" rx="14" fill="url(#envBack)" stroke="#d9c59e" stroke-width="1.5" filter="url(#soft)"/>

                    <g transform="rotate(-4 250 170)">
                        <rect x="146" y="92" width="208" height="182" rx="12" fill="url(#letter)" stroke="#d9c59e" stroke-width="1.5"/>
                        <rect x="186" y="124" width="128" height="62" rx="10" fill="#fffdf8" stroke="#c39a4e" stroke-width="1.5"/>
                        <circle cx="198" cy="138" r="4" fill="none" stroke="#c39a4e" stroke-width="1.5"/>
                        <text x="250" y="164" text-anchor="middle" font-family="'Bodoni Moda', Georgia, serif" font-style="italic" font-size="25" fill="#0c241a">¿A quién?</text>
                        <path d="M178 208 H322" stroke="#c39a4e" stroke-width="2" stroke-linecap="round" opacity="0.45"/>
                        <path d="M188 226 H312" stroke="#c39a4e" stroke-width="2" stroke-linecap="round" opacity="0.3"/>
                        <path d="M200 244 H300" stroke="#c39a4e" stroke-width="2" stroke-linecap="round" opacity="0.2"/>
                        <path d="M232 92 h22 v112 l-11 -10 -11 10 Z" fill="#b0122f" opacity="0.9"/>
                    </g>

                    <path d="M108 252 L250 346 L392 252 L392 366 A14 14 0 0 1 378 380 H122 A14 14 0 0 1 108 366 Z" fill="url(#envFront)" stroke="#d9c59e" stroke-width="1.5"/>
                    <path d="M108 252 L250 346 L392 252" stroke="#d9c59e" stroke-width="1.5" fill="none" opacity="0.7"/>

                    <g filter="url(#sealDrop)">
                        <circle cx="250" cy="332" r="31" fill="url(#wax)"/>
                        <circle cx="250" cy="332" r="24" fill="none" stroke="#f6d9b8" stroke-opacity="0.35" stroke-width="1.5"/>
                        <path d="M250 318 l3.6 8.4 9 .7 -6.8 6.1 2.1 8.8 -7.9 -4.8 -7.9 4.8 2.1 -8.8 -6.8 -6.1 9 -.7 Z" fill="#f6d9b8" fill-opacity="0.85"/>
                    </g>

                    <g fill="#e7c98c" opacity="0.85">
                        <path d="M96 140 L98.2 147.8 L106 150 L98.2 152.2 L96 160 L93.8 152.2 L86 150 L93.8 147.8 Z"/>
                        <path d="M414 172 L415.5 177.5 L421 179 L415.5 180.5 L414 186 L412.5 180.5 L407 179 L412.5 177.5 Z"/>
                        <path d="M392 112 L393.1 115.9 L397 117 L393.1 118.1 L392 122 L390.9 118.1 L387 117 L390.9 115.9 Z"/>
                    </g>
                </svg>
            </div>
        </div>
    </section>

    <div class="ticker" aria-hidden="true">
        <div class="ticker-track">
            <span>Familia</span><i></i><span>Sorpresa</span><i></i><span>Regalos</span><i></i><span>Nochebuena</span><i></i><span>Un sobre</span><i></i>
            <span>Familia</span><i></i><span>Sorpresa</span><i></i><span>Regalos</span><i></i><span>Nochebuena</span><i></i><span>Un sobre</span><i></i>
        </div>
    </div>

    <section class="section" id="como-funciona">
        <div class="container">
            <div class="sec-head reveal">
                <div class="sec-ornament" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.6 14.2 9.8 22.4 12 14.2 14.2 12 22.4 9.8 14.2 1.6 12 9.8 9.8 Z"/></svg>
                </div>
                <h2>Así de fácil.<br>Así de bonito.</h2>
                <p class="sec-lede">Nosotros repartimos los nombres; tú solo tienes que pensar en el regalo.</p>
            </div>

            <ol class="garland">
                <li class="garland-step reveal">
                    <span class="garland-node">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <span class="garland-index">01</span>
                    <h3>Apúntate</h3>
                    <p>Solo necesitamos lo básico para guardarte un lugar en el intercambio.</p>
                    <ul class="check-list">
                        <li>Tu nombre, para que te reconozcan</li>
                        <li>Un correo para entrar</li>
                        <li>Una contraseña para tu cuenta</li>
                    </ul>
                    <a class="text-link" href="{{ route('register') }}">Empezar <span aria-hidden="true">→</span></a>
                </li>

                <li class="garland-step reveal">
                    <span class="garland-node">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 3h5v5"></path>
                            <path d="M4 20 21 3"></path>
                            <path d="M21 16v5h-5"></path>
                            <path d="M15 15l6 6"></path>
                            <path d="M4 4l5 5"></path>
                        </svg>
                    </span>
                    <span class="garland-index">02</span>
                    <h3>Hacemos el sorteo</h3>
                    <p>Cuando estemos todos, alguien pulsa el botón y la magia se hace sola.</p>
                    <ul class="check-list">
                        <li>Cada uno regala a otra persona</li>
                        <li>Cada uno recibe un regalo</li>
                        <li>Nadie se regala a sí mismo</li>
                    </ul>
                    <a class="text-link" href="{{ route('login') }}">Entrar <span aria-hidden="true">→</span></a>
                </li>

                <li class="garland-step reveal">
                    <span class="garland-node">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="m3 7 9 6 9-6"></path>
                        </svg>
                    </span>
                    <span class="garland-index">03</span>
                    <h3>Descubre a tu amigo invisible</h3>
                    <p>Entra a tu panel y ahí verás a quién te toca regalar. El secreto es solo tuyo.</p>
                    <ul class="check-list">
                        <li>El nombre que te toca, solo para ti</li>
                        <li>Lista de quienes estamos dentro</li>
                        <li>El sorteo no se repite</li>
                    </ul>
                    <a class="text-link" href="{{ route('dashboard') }}">Ver panel <span aria-hidden="true">→</span></a>
                </li>
            </ol>
        </div>
    </section>

    <section class="section section-band" id="reglas">
        <div class="container band-grid">
            <div class="reveal">
                <h2>Que nadie se quede<br>sin regalo.</h2>
                <p>Mezclamos todos los nombres una sola vez. Cada uno regala a otra persona, nadie se queda fuera y nadie se regala a sí mismo. Después, ya no se apunta nadie más.</p>
                <a class="btn btn-light" href="{{ route('register') }}">Quiero apuntarme</a>
            </div>

            <div class="code-panel reveal" aria-label="Así repartimos los nombres">
                <span class="code-seal" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.6 14.2 9.8 22.4 12 14.2 14.2 12 22.4 9.8 14.2 1.6 12 9.8 9.8 Z"/></svg>
                </span>
                <h3>Así lo repartimos</h3>
                <span class="code-line">1. Juntamos todos los nombres</span>
                <span class="code-line code-line-2">2. Los mezclamos bien</span>
                <span class="code-line code-line-3">3. Cada uno regala al siguiente</span>
                <span class="code-line code-line-4">4. Nadie se regala a sí mismo</span>
                <span class="code-line">5. El círculo se cierra</span>
                <span class="code-line">6. Ya no se apunta nadie más</span>
            </div>
        </div>
    </section>

    <section class="section section-cta">
        <div class="container reveal">
            <span class="cta-star" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.6 14.2 9.8 22.4 12 14.2 14.2 12 22.4 9.8 14.2 1.6 12 9.8 9.8 Z"/></svg>
            </span>
            <h2>Este año, la sorpresa empieza contigo.</h2>
            <p class="cta-sub">Apúntate, espera el sorteo y prepara algo especial para tu amigo invisible.</p>
            <div class="cta-buttons">
                @auth
                    <a class="btn btn-light btn-lg" href="{{ route('dashboard') }}">Ir a mi panel</a>
                @else
                    <a class="btn btn-light btn-lg" href="{{ route('register') }}">Crea tu cuenta</a>
                    <a class="btn btn-ghost btn-lg" href="{{ route('login') }}">Ya tengo cuenta</a>
                @endauth
            </div>
        </div>
    </section>
@endsection
