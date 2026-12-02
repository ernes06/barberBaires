@extends('layouts.app')

@section('title', $cliente->nombre.' | BarberBaires')

@php
    use App\Models\Turno;
    use App\Support\Fecha;

    $turnos = $cliente->turnos->sortByDesc(fn ($turno) => $turno->fecha->format('Y-m-d').' '.$turno->hora);
    $visitas = $turnos->where('estado', 'completado');
@endphp

@section('content')
    <div class="clientes-encabezado">
        <div class="d-flex align-items-center gap-3">
            <span class="iniciales iniciales-grande {{ $cliente->colorIniciales() }}" aria-hidden="true">{{ $cliente->iniciales() }}</span>
            <div>
                <p class="eyebrow mb-1"><a href="{{ route('clientes.index') }}">Clientes</a></p>
                <h1 class="titulo-pantalla">{{ $cliente->nombre }}</h1>
            </div>
        </div>
        <a href="{{ route('turnos.create', ['cliente_id' => $cliente->id]) }}" class="btn-bb btn-bb-primario">
            <x-icono nombre="mas" /> Dar turno
        </a>
    </div>

    <div class="ficha ficha-ancha mb-4">
        <dl class="ficha-datos ficha-datos-4">
            <div>
                <dt>Celular</dt>
                <dd>{{ $cliente->telefono }}</dd>
            </div>
            <div>
                <dt>Email</dt>
                <dd>{{ $cliente->email ?? '—' }}</dd>
            </div>
            <div>
                <dt>Cliente desde</dt>
                <dd>{{ $cliente->created_at->translatedFormat('j \d\e F \d\e Y') }}</dd>
            </div>
            <div>
                <dt>Visitas</dt>
                <dd class="numero ficha-precio">{{ $visitas->count() }}</dd>
            </div>
        </dl>

        <div class="ficha-pie">
            <a href="{{ route('clientes.edit', $cliente) }}" class="btn-bb btn-bb-linea"><x-icono nombre="editar" /> Editar</a>

            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="ms-auto"
                  data-confirm="¿Seguro que querés borrar a {{ $cliente->nombre }}?"
                  onsubmit="return confirm(this.dataset.confirm)">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-icono btn-icono-peligro" aria-label="Borrar a {{ $cliente->nombre }}" title="Borrar cliente">
                    <x-icono nombre="borrar" />
                </button>
            </form>
        </div>
    </div>

    <h2 class="titulo-seccion">Historial</h2>

    <div class="tabla-bb">
        <table>
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Hora</th>
                    <th scope="col">Servicio</th>
                    <th scope="col">Barbero</th>
                    <th scope="col" class="text-end">Precio</th>
                    <th scope="col">Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($turnos as $turno)
                    <tr>
                        <td class="text-nowrap">{{ Fecha::corta($turno->fecha) }}/{{ $turno->fecha->format('y') }}</td>
                        <td>
                            <a href="{{ route('turnos.show', $turno) }}" class="numero celda-hora"
                               aria-label="Ver turno del {{ Fecha::larga($turno->fecha) }} a las {{ $turno->horaCorta() }}">{{ $turno->horaCorta() }}</a>
                        </td>
                        <td>{{ $turno->nombreServicio() }}</td>
                        <td>{{ $turno->barbero?->nombreCorto() ?? '—' }}</td>
                        <td class="text-end numero celda-precio text-nowrap">{{ $turno->precio() ? Turno::pesos($turno->precio()) : '—' }}</td>
                        <td>@include('turnos._estado')</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="vacio">Este cliente todavía no tiene turnos</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
