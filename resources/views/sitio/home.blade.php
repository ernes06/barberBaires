@extends('layouts.sitio')

@section('title', config('barberia.nombre').' · Barbería en '.config('barberia.barrio'))

@php use App\Models\Turno; @endphp

@section('content')
    <div class="home">
        <header class="home-header">
            <a href="{{ route('inicio') }}" class="home-logo">Barber<br>Baires</a>
            <nav class="home-nav" aria-label="Secciones">
                <a href="#servicios">Servicios</a>
                <a href="#equipo">Equipo</a>
                <a href="#donde">Dónde estamos</a>
            </nav>
            <a href="{{ route('reserva') }}" class="btn-bb btn-bb-negro">Reservar turno</a>
        </header>

        <main>
            {{-- Hero --}}
            <section class="hero" aria-labelledby="hero-titulo">
                <div class="hero-texto">
                    <h1 id="hero-titulo" class="hero-titulo">
                        <span>Corte.</span>
                        <span>Barba.</span>
                        <span class="hero-navaja">Navaja.</span>
                    </h1>
                    <div class="hero-pie">
                        <p>{{ config('barberia.descripcion') }}</p>
                        <a href="{{ route('reserva') }}" class="btn-bb btn-bb-primario btn-bb-grande">
                            <x-icono nombre="flecha" /> Reservar
                        </a>
                    </div>
                </div>
                <div class="hero-fotos" aria-hidden="true">
                    <div class="foto foto-local"><span>Foto del local · B/N · 4:5</span></div>
                    <div class="foto"><span>Fade</span></div>
                    <div class="foto"><span>Navaja</span></div>
                </div>
            </section>

            {{-- Servicios --}}
            <section id="servicios" class="home-seccion servicios" aria-labelledby="servicios-titulo">
                <div>
                    <h2 id="servicios-titulo" class="titulo-seccion-home">Servicios</h2>
                    <p class="servicios-intro">Todos incluyen lavado y terminación con producto. Precios finales, se paga en el local.</p>
                </div>
                <ul class="servicios-lista">
                    @foreach (Turno::SERVICIOS as $servicio)
                        <li>
                            <span class="servicio-nombre">{{ $servicio['nombre'] }}</span>
                            <span class="servicio-detalle">{{ $servicio['detalle'] }}</span>
                            <span class="servicio-duracion">{{ $servicio['duracion'] }} min</span>
                            <span class="servicio-precio numero">{{ Turno::pesos($servicio['precio']) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Equipo --}}
            <section id="equipo" class="home-seccion" aria-labelledby="equipo-titulo">
                <h2 id="equipo-titulo" class="titulo-seccion-home">El equipo</h2>
                <div class="equipo">
                    @foreach ($barberos as $barbero)
                        <article class="barbero">
                            <span class="barbero-foto" aria-hidden="true">Foto · Retrato 1:1</span>
                            <span class="barbero-iniciales" aria-hidden="true">{{ $barbero->iniciales() }}</span>
                            <div class="barbero-datos">
                                <h3>{{ $barbero->nombre }}</h3>
                                <p>{{ $barbero->especialidad }}</p>
                                <a href="{{ route('reserva', ['barbero' => $barbero->id]) }}">
                                    Reservar con {{ $barbero->nombreCorto() }} <x-icono nombre="flecha" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- Dónde estamos --}}
            <section id="donde" class="home-seccion donde" aria-labelledby="donde-titulo">
                <h2 id="donde-titulo" class="donde-direccion">{{ config('barberia.direccion') }}</h2>
                <div class="donde-pie">
                    <dl class="donde-datos">
                        <div>
                            <dt>Barrio</dt>
                            <dd>{{ config('barberia.barrio') }}</dd>
                        </div>
                        <div>
                            <dt>Horario</dt>
                            <dd>{{ config('barberia.dias') }}<br>{{ config('barberia.horario') }}</dd>
                        </div>
                        <div>
                            <dt>Cómo llegar</dt>
                            <dd>{{ config('barberia.como_llegar') }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('reserva') }}" class="btn-bb btn-bb-primario btn-bb-grande">Reservá tu turno</a>
                </div>
            </section>
        </main>

        <footer class="home-footer">
            <span>© {{ config('barberia.nombre') }} · Palermo, Buenos Aires</span>
            <a href="{{ auth()->check() ? route('turnos.hoy') : route('login') }}">Acceso barberos</a>
        </footer>
    </div>
@endsection
