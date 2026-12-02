@extends('layouts.app')

@section('title', 'Turnos | BarberBaires')

@php
    use App\Http\Controllers\TurnoController;
    use App\Models\Turno;
    use App\Support\Fecha;
@endphp

@section('content')
    <div class="clientes-encabezado">
        <div>
            <p class="eyebrow mb-1">{{ $titulo }}</p>
            <h1 class="titulo-pantalla">Turnos</h1>
        </div>
        <a href="{{ route('turnos.create') }}" class="btn-bb btn-bb-primario">
            <x-icono nombre="mas" /> Nuevo turno
        </a>
    </div>

    {{-- Filtros: se envían por GET (quedan en la URL). Los select se aplican solos al cambiarlos. --}}
    <form action="{{ route('turnos.index') }}" method="GET" class="franja-filtros">
        <div class="filtro-ancho">
            <label for="buscar" class="form-label">Cliente</label>
            <input type="search" id="buscar" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Nombre">
        </div>
        <div>
            <label for="periodo" class="form-label">Fecha</label>
            <select id="periodo" name="periodo" class="form-select" onchange="this.form.requestSubmit()">
                @foreach (TurnoController::PERIODOS as $clave => $nombre)
                    <option value="{{ $clave }}" @selected($periodo === $clave)>{{ $nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="barbero_id" class="form-label">Barbero</label>
            <select id="barbero_id" name="barbero_id" class="form-select" onchange="this.form.requestSubmit()">
                <option value="">Todos</option>
                @foreach ($barberos as $barbero)
                    <option value="{{ $barbero->id }}" @selected(request('barbero_id') == $barbero->id)>{{ $barbero->nombreCorto() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="estado" class="form-label">Estado</label>
            <select id="estado" name="estado" class="form-select" onchange="this.form.requestSubmit()">
                <option value="">Todos</option>
                @foreach (Turno::ESTADOS as $clave => $nombre)
                    <option value="{{ $clave }}" @selected(request('estado') === $clave)>{{ $nombre }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="visually-hidden-focusable btn-bb btn-bb-negro">Filtrar</button>
    </form>

    <div class="tabla-bb">
        <table>
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Hora</th>
                    <th scope="col">Cliente</th>
                    <th scope="col">Servicio</th>
                    <th scope="col">Barbero</th>
                    <th scope="col" class="text-end">Precio</th>
                    <th scope="col">Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($turnos as $turno)
                    <tr>
                        <td class="text-nowrap">{{ Fecha::corta($turno->fecha) }}</td>
                        <td>
                            <a href="{{ route('turnos.show', $turno) }}" class="numero celda-hora"
                               aria-label="Ver turno de {{ $turno->cliente->nombre }} a las {{ $turno->horaCorta() }}">{{ $turno->horaCorta() }}</a>
                        </td>
                        <td><a href="{{ route('clientes.show', $turno->cliente) }}" class="cliente-nombre">{{ $turno->cliente->nombre }}</a></td>
                        <td class="text-nowrap">{{ $turno->nombreServicio() }}</td>
                        <td>{{ $turno->barbero?->nombreCorto() ?? '—' }}</td>
                        <td class="text-end numero celda-precio text-nowrap">{{ $turno->precio() ? Turno::pesos($turno->precio()) : '—' }}</td>
                        <td>@include('turnos._estado')</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="vacio">No hay turnos con estos filtros</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.paginacion', [
        'paginas' => $turnos,
        'texto' => $turnos->total().' '.($turnos->total() === 1 ? 'turno' : 'turnos').match ($periodo) {
            'hoy' => ' hoy',
            'semana' => ' esta semana',
            default => '',
        },
    ])
@endsection
