@extends('layouts.app')

@section('title', 'Turno de '.$turno->cliente->nombre.' | BarberBaires')

@php
    use App\Models\Turno;
    use App\Support\Fecha;
@endphp

@section('content')
    <div class="clientes-encabezado angosto">
        <div>
            <p class="eyebrow mb-1">{{ ucfirst(Fecha::larga($turno->fecha)) }}</p>
            <h1 class="titulo-pantalla">
                <span class="visually-hidden">Turno de las </span>{{ $turno->horaCorta() }}
                <span class="titulo-detalle">{{ $turno->cliente->nombre }}</span>
            </h1>
        </div>
        @include('turnos._estado')
    </div>

    <div class="ficha">
        <dl class="ficha-datos">
            <div>
                <dt>Cliente</dt>
                <dd>
                    <a href="{{ route('clientes.show', $turno->cliente) }}">{{ $turno->cliente->nombre }}</a>
                    <span class="text-body-secondary">· {{ $turno->cliente->telefono }}</span>
                </dd>
            </div>
            <div>
                <dt>Barbero</dt>
                <dd>{{ $turno->barbero?->nombre ?? 'Sin asignar' }}</dd>
            </div>
            <div>
                <dt>Servicio</dt>
                <dd>{{ $turno->nombreServicio() }} · {{ $turno->duracion() }} min</dd>
            </div>
            <div>
                <dt>Precio</dt>
                <dd class="numero ficha-precio">{{ $turno->precio() ? Turno::pesos($turno->precio()) : '—' }}</dd>
            </div>
            <div class="ficha-ancho">
                <dt>Notas</dt>
                <dd>{{ $turno->notas ?? '—' }}</dd>
            </div>
        </dl>

        <div class="ficha-pie">
            @include('turnos._acciones_estado')

            @if ($turno->estaPendiente())
                <a href="{{ route('turnos.edit', $turno) }}" class="btn-bb btn-bb-linea"><x-icono nombre="editar" /> Editar</a>
            @endif

            <form action="{{ route('turnos.destroy', $turno) }}" method="POST" class="ms-auto"
                  onsubmit="return confirm('¿Seguro que querés borrar este turno? No se puede deshacer.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-icono btn-icono-peligro" aria-label="Borrar turno" title="Borrar turno">
                    <x-icono nombre="borrar" />
                </button>
            </form>
        </div>
    </div>

    <p class="mt-4"><a href="{{ route('turnos.index') }}" class="volver"><x-icono nombre="flecha-izquierda" /> Volver a turnos</a></p>
@endsection
