@extends('layouts.app')

@section('title', 'Mi panel')

@section('content')
    <div class="container py-10 sm:py-14">
        @include('partials.errors')

        @if ($assignment)
            <section class="panel panel-dark reveal row">
                <p class="text-sm text-white/60">Tu amigo invisible</p>
                <h1 class="reveal-name">{{ $assignment->receiver->name }}</h1>
                <p class="mt-5 max-w-xl text-sm leading-relaxed text-white/65">Guarda el secreto hasta el día del intercambio. Nadie más debe saberlo.</p>

                <div class="reveal-tags">
                    <span>Sorteo hecho</span>
                    <span>Nombre guardado</span>
                    <span>Secreto a salvo</span>
                </div>
            </section>

            <section class="panel panel-muted mt-6 reveal row">
                <h2 class="text-lg">Ideas para su regalo</h2>

                @if ($assignment->receiver->gift_ideas || $assignment->receiver->gift_size || $assignment->receiver->gift_style || $assignment->receiver->gift_notes)
                    <dl class="preference-list">
                        @if ($assignment->receiver->gift_ideas)
                            <div class="preference-item">
                                <dt class="preference-label">Le encanta</dt>
                                <dd class="preference-value">{{ $assignment->receiver->gift_ideas }}</dd>
                            </div>
                        @endif

                        @if ($assignment->receiver->gift_size)
                            <div class="preference-item">
                                <dt class="preference-label">Talla o medidas</dt>
                                <dd class="preference-value">{{ $assignment->receiver->gift_size }}</dd>
                            </div>
                        @endif

                        @if ($assignment->receiver->gift_style)
                            <div class="preference-item">
                                <dt class="preference-label">Sus colores o estilos</dt>
                                <dd class="preference-value">{{ $assignment->receiver->gift_style }}</dd>
                            </div>
                        @endif

                        @if ($assignment->receiver->gift_notes)
                            <div class="preference-item">
                                <dt class="preference-label">Nota para su amigo invisible</dt>
                                <dd class="preference-value">{{ $assignment->receiver->gift_notes }}</dd>
                            </div>
                        @endif
                    </dl>
                @else
                    <p class="mt-3 text-sm text-pine/60">No ha dejado pistas. Aquí toca improvisar.</p>
                @endif
            </section>

            <section class="panel panel-muted mt-6 reveal row">
                <h2 class="text-lg">Ya estamos todos</h2>
                <p class="mt-2 text-sm text-pine/60">El sorteo ya se hizo, así que ya no se puede apuntar nadie más.</p>
            </section>
        @elseif ($drawWasHeld)
            <section class="panel reveal">
                <h1>El sorteo ya se hizo</h1>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-pine/60">No te apuntaste a tiempo. Ya no puedes sumarte a este intercambio.</p>
                <a class="btn btn-ghost mt-8" href="{{ route('home') }}">Volver al inicio</a>
            </section>
        @else
            <section class="reveal">
                <h1>Hola, {{ auth()->user()->name }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-pine/60">Cuando estemos todos apuntados, cualquiera del grupo puede hacer el sorteo. Cada persona regala a otra y nadie se regala a sí mismo.</p>

                <div class="pipeline" aria-label="Estado del sorteo">
                    <div class="pipe-node active">
                        <span class="pipe-lamp"></span>
                        <span class="pipe-copy">
                            <span class="pipe-name">Apuntados</span>
                            <span class="pipe-sub">Ya estás dentro</span>
                        </span>
                    </div>
                    <div class="pipe-node">
                        <span class="pipe-lamp"></span>
                        <span class="pipe-copy">
                            <span class="pipe-name">Sorteo</span>
                            <span class="pipe-sub">Falta repartir los nombres</span>
                        </span>
                    </div>
                    <div class="pipe-node">
                        <span class="pipe-lamp"></span>
                        <span class="pipe-copy">
                            <span class="pipe-name">Tu amigo invisible</span>
                            <span class="pipe-sub">Aquí verás a quién te toca regalar</span>
                        </span>
                    </div>
                </div>
            </section>

            <div class="mt-8 grid grid-cols-1 gap-6">
                <section class="panel reveal">
                    <div class="card-top">
                        <div class="card-icon green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 3h5v5"></path>
                                <path d="M4 20 21 3"></path>
                                <path d="M21 16v5h-5"></path>
                                <path d="M15 15l6 6"></path>
                                <path d="M4 4l5 5"></path>
                            </svg>
                        </div>
                        <span class="card-tag">Sorteo</span>
                    </div>
                    <h2 class="mt-4">¿Hacemos el sorteo?</h2>
                    <p class="mt-3 text-sm leading-relaxed text-pine/60">Hacen falta al menos dos personas. Cuando hagamos el sorteo, ya no se podrá apuntar nadie más.</p>

                    <form class="mt-8" method="POST" action="{{ route('draw') }}" onsubmit="return confirm('¿Hacemos el sorteo ahora? Después no se puede repetir.');">
                        @csrf
                        <button class="btn btn-primary btn-lg" type="submit" {{ $participants->count() < 2 ? 'disabled' : '' }}>Hacer el sorteo</button>
                    </form>

                    <p class="mono-note"><span class="lamp lamp-green"></span>{{ $participants->count() }} persona{{ $participants->count() === 1 ? '' : 's' }} en el sobre</p>

                    @if ($participants->count() < 2)
                        <p class="mt-4 text-sm font-semibold text-cranberry">Hacen falta al menos dos personas.</p>
                    @endif
                </section>

                <section class="panel panel-muted reveal">
                    <h2 class="text-lg">Nombres en el sobre</h2>
                    <ul class="participant-list">
                        @foreach ($participants as $participant)
                            <li class="participant-item">
                                <span class="participant-avatar">{{ mb_substr($participant->name, 0, 1) }}</span>
                                <span>{{ $participant->name }}</span>
                                @if ($participant->id === auth()->id())
                                    <span class="participant-you">Tú</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>
        @endif
    </div>
@endsection
