@extends('layouts.sitio')

@section('title', 'Turno confirmado | '.config('barberia.nombre'))

@php
    use App\Models\Turno;
    use App\Support\Fecha;
@endphp

@section('content')
    <div class="reserva-fondo">
        <section class="reserva confirmada" aria-labelledby="confirmada-titulo">
            <span class="pill pill-ok"><span aria-hidden="true">✓</span> Turno confirmado</span>

            <h1 id="confirmada-titulo" class="confirmada-titulo">
                Te esperamos, <span>{{ explode(' ', $turno->cliente->nombre)[0] }}.</span>
            </h1>

            <dl class="ficha-datos confirmada-datos">
                <div>
                    <dt>Cuándo</dt>
                    <dd>{{ ucfirst(Fecha::larga($turno->fecha)) }}, {{ $turno->horaCorta() }}</dd>
                </div>
                <div>
                    <dt>Servicio</dt>
                    <dd>{{ $turno->nombreServicio() }} · {{ $turno->duracion() }} min</dd>
                </div>
                <div>
                    <dt>Barbero</dt>
                    <dd>{{ $turno->barbero->nombre }}</dd>
                </div>
                <div>
                    <dt>Total</dt>
                    <dd class="numero ficha-precio">{{ Turno::pesos($turno->precio()) }}</dd>
                </div>
                <div class="ficha-ancho">
                    <dt>Dónde</dt>
                    <dd>{{ config('barberia.direccion') }}, {{ config('barberia.barrio') }} · {{ config('barberia.como_llegar') }}</dd>
                </div>
            </dl>

            <p class="text-body-secondary">Si no podés venir, avisanos por WhatsApp así le damos el lugar a otro.</p>

            <div class="reserva-botones">
                <a href="{{ route('inicio') }}" class="btn-bb btn-bb-linea">Volver al inicio</a>
                <a href="{{ route('reserva') }}" class="btn-bb btn-bb-primario">Reservar otro turno</a>
            </div>
        </section>
    </div>
@endsection
