@extends('layouts.app')

@section('title', 'Clientes | BarberBaires')

@php
    use App\Models\Cliente;

    // los links de las pestañas conservan la búsqueda y el barbero elegidos
    $urlPestana = fn ($pestana) => route('clientes.index', array_filter([
        'pestana' => $pestana === 'todos' ? null : $pestana,
        'buscar' => request('buscar'),
        'barbero_id' => request('barbero_id'),
    ]));
    $pestanas = ['todos' => 'Todos', 'frecuentes' => 'Frecuentes', 'inactivos' => 'Inactivos'];
@endphp

@section('content')
    {{-- Pestañas a la izquierda; totales a la derecha --}}
    <div class="clientes-barra">
        <nav class="segmentos" aria-label="Filtrar clientes">
            @foreach ($pestanas as $clave => $nombre)
                <a href="{{ $urlPestana($clave) }}" @if ($pestana === $clave) aria-current="page" @endif
                   @if ($clave === 'frecuentes') title="Con {{ Cliente::VISITAS_FRECUENTE }} visitas o más" @endif
                   @if ($clave === 'inactivos') title="Sin turnos en los últimos {{ Cliente::DIAS_INACTIVO }} días" @endif>
                    {{ $nombre }} <span class="visually-hidden">({{ $totales[$clave] }})</span>
                </a>
            @endforeach
        </nav>

        <dl class="clientes-totales">
            <div><dt>Clientes totales:</dt> <dd>{{ $totales['todos'] }}</dd></div>
            <div><dt>Nuevos este mes:</dt> <dd>{{ $totales['nuevos_del_mes'] }}</dd></div>
        </dl>
    </div>

    <div class="clientes-encabezado">
        <div class="clientes-titulo">
            <h1 class="titulo-pantalla">Clientes</h1>
            <a href="{{ route('clientes.create') }}" class="btn-bb btn-bb-primario">
                <x-icono nombre="mas" /> Nuevo cliente
            </a>
            <a href="{{ route('clientes.importar') }}" class="btn-bb btn-bb-linea">Importar clientes</a>
            <a href="{{ route('clientes.exportar') }}" class="btn-bb btn-bb-linea">Exportar (Excel)</a>
        </div>

        <form action="{{ route('clientes.index') }}" method="GET" class="filtro-barbero">
            @foreach (['pestana', 'buscar'] as $campo)
                @if (request()->filled($campo))
                    <input type="hidden" name="{{ $campo }}" value="{{ request($campo) }}">
                @endif
            @endforeach
            <label for="barbero_id" class="form-label mb-0">Barbero</label>
            <select id="barbero_id" name="barbero_id" class="form-select" onchange="this.form.requestSubmit()">
                <option value="">Todos</option>
                @foreach ($barberos as $barbero)
                    <option value="{{ $barbero->id }}" @selected(request('barbero_id') == $barbero->id)>{{ $barbero->nombreCorto() }}</option>
                @endforeach
            </select>
            <button type="submit" class="visually-hidden-focusable btn-bb btn-bb-negro">Filtrar</button>
        </form>
    </div>

    @if (request()->filled('buscar'))
        <p class="clientes-busqueda">
            Resultados para <strong>"{{ request('buscar') }}"</strong>
            <a href="{{ route('clientes.index', array_filter(['pestana' => request('pestana'), 'barbero_id' => request('barbero_id')])) }}">Limpiar búsqueda</a>
        </p>
    @endif

    @session('errores_importacion')
        <div class="aviso aviso-error" role="alert">
            <strong>Estas filas no se importaron:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($value as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endsession

    <div class="tabla-bb">
        <table>
            <thead>
                <tr>
                    <th scope="col">Foto</th>
                    <th scope="col">Cliente</th>
                    <th scope="col">Celular</th>
                    <th scope="col">Email</th>
                    <th scope="col">Barbero</th>
                    <th scope="col">Visitas</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-center">Operación</th>
                    <th scope="col" class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clientes as $cliente)
                    <tr>
                        <td>
                            <span class="iniciales {{ $cliente->colorIniciales() }}" aria-hidden="true">{{ $cliente->iniciales() }}</span>
                        </td>
                        <td><a href="{{ route('clientes.show', $cliente) }}" class="cliente-nombre">{{ $cliente->nombre }}</a></td>
                        <td class="text-nowrap">{{ $cliente->telefono }}</td>
                        <td>{{ $cliente->email ?? '—' }}</td>
                        <td>{{ $cliente->ultimoTurno?->barbero?->nombreCorto() ?? '—' }}</td>
                        <td class="numero cliente-visitas">{{ $cliente->visitas }}</td>
                        <td>
                            @if ($cliente->activo)
                                <span class="pill pill-ok"><span aria-hidden="true">●</span> Activo</span>
                            @else
                                <span class="pill pill-apagado"><span aria-hidden="true">○</span> Inactivo</span>
                            @endif
                        </td>
                        <td class="text-nowrap text-center">
                            <a href="{{ route('clientes.show', $cliente) }}" class="btn-icono"
                               aria-label="Ver historial de {{ $cliente->nombre }}" title="Historial">
                                <x-icono nombre="historial" />
                            </a>
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn-icono"
                               aria-label="Editar a {{ $cliente->nombre }}" title="Editar">
                                <x-icono nombre="editar" />
                            </a>
                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline"
                                  data-confirm="¿Seguro que querés borrar a {{ $cliente->nombre }}?"
                                  onsubmit="return confirm(this.dataset.confirm)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icono btn-icono-peligro"
                                        aria-label="Borrar a {{ $cliente->nombre }}" title="Borrar">
                                    <x-icono nombre="borrar" />
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('turnos.create', ['cliente_id' => $cliente->id]) }}" class="btn-bb btn-bb-negro btn-bb-chico"
                               aria-label="Dar turno a {{ $cliente->nombre }}">Dar turno</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="vacio">
                            @if (request()->filled('buscar'))
                                No hay clientes que coincidan con "{{ request('buscar') }}"
                            @elseif ($pestana === 'frecuentes')
                                Todavía no hay clientes con {{ Cliente::VISITAS_FRECUENTE }} visitas o más
                            @elseif ($pestana === 'inactivos')
                                No hay clientes inactivos
                            @else
                                Todavía no hay clientes cargados
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.paginacion', [
        'paginas' => $clientes,
        'texto' => 'Mostrando '.$clientes->count().' de '.$clientes->total().' '.($clientes->total() === 1 ? 'cliente' : 'clientes'),
    ])
@endsection
