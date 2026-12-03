@extends('layouts.app')

@section('title', 'Panel')

@section('content')
    <div class="container py-10 sm:py-14">
        @include('partials.errors')

        @if ($assignment)
            <section class="panel panel-dark reveal row">
                <p class="text-sm text-white/60">Tu destinatario</p>
                <h1 class="reveal-name">{{ $assignment->receiver->name }}</h1>
                <p class="mt-5 max-w-xl text-sm leading-relaxed text-white/65">Guárdate el nombre hasta el momento de la entrega. Nadie más debe saberlo.</p>

                <div class="reveal-tags">
                    <span>Sorteo realizado</span>
                    <span>Asignación guardada</span>
                    <span>Sin cambios</span>
                </div>
            </section>

            <section class="panel panel-muted mt-6 reveal row">
                <h2 class="text-lg">Lo que le gustaría recibir</h2>

                @if ($assignment->receiver->gift_ideas || $assignment->receiver->gift_size || $assignment->receiver->gift_style || $assignment->receiver->gift_notes)
                    <dl class="preference-list">
                        @if ($assignment->receiver->gift_ideas)
                            <div class="preference-item">
                                <dt class="preference-label">Le gustaría recibir</dt>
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
                                <dt class="preference-label">Colores o estilos favoritos</dt>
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
                    <p class="mt-3 text-sm text-pine/60">Este participante no dejó preferencias.</p>
                @endif
            </section>

            <section class="panel panel-muted mt-6 reveal row">
                <h2 class="text-lg">El círculo está cerrado</h2>
                <p class="mt-2 text-sm text-pine/60">El registro quedó cerrado cuando se ejecutó el sorteo. Ya no se aceptan nuevos participantes.</p>
            </section>
        @elseif ($drawWasHeld)
            <section class="panel reveal">
                <h1>El sorteo ya se realizó</h1>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-pine/60">Tu cuenta no forma parte de las asignaciones actuales. No se aceptan nuevos participantes después del sorteo.</p>
                <a class="btn btn-ghost mt-8" href="{{ route('home') }}">Volver al inicio</a>
            </section>
        @else
            <section class="reveal">
                <h1>Hola, {{ auth()->user()->name }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-pine/60">Cuando todos estén registrados, cualquiera del grupo puede sortear. Se asignará una persona distinta a cada participante y nadie podrá repetir el sorteo.</p>

                <div class="pipeline" aria-label="Estado del sorteo">
                    <div class="pipe-node active">
                        <span class="pipe-lamp"></span>
                        <span class="pipe-copy">
                            <span class="pipe-name">Registro</span>
                            <span class="pipe-sub">Tu alta ya está confirmada</span>
                        </span>
                    </div>
                    <div class="pipe-node">
                        <span class="pipe-lamp"></span>
                        <span class="pipe-copy">
                            <span class="pipe-name">Sorteo</span>
                            <span class="pipe-sub">Falta ejecutar la cadena</span>
                        </span>
                    </div>
                    <div class="pipe-node">
                        <span class="pipe-lamp"></span>
                        <span class="pipe-copy">
                            <span class="pipe-name">Revelación</span>
                            <span class="pipe-sub">Aquí aparecerá tu destinatario</span>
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
                    <h2 class="mt-4">Listo para sortear</h2>
                    <p class="mt-3 text-sm leading-relaxed text-pine/60">Se necesitan al menos dos participantes. Después de sortear, el registro se cierra para todos.</p>

                    <form class="mt-8" method="POST" action="{{ route('draw') }}" onsubmit="return confirm('¿Realizar el sorteo ahora? No se podrá repetir.');">
                        @csrf
                        <button class="btn btn-primary btn-lg" type="submit" {{ $participants->count() < 2 ? 'disabled' : '' }}>Realizar sorteo</button>
                    </form>

                    <p class="mono-note"><span class="lamp lamp-green"></span>{{ $participants->count() }} participante{{ $participants->count() === 1 ? '' : 's' }} en el sobre</p>

                    @if ($participants->count() < 2)
                        <p class="mt-4 text-sm font-semibold text-cranberry">Se necesitan al menos dos participantes.</p>
                    @endif
                </section>

                <section class="panel panel-muted reveal">
                    <h2 class="text-lg">Ya están en el sobre</h2>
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
