@extends('layouts.app')

@section('title', 'Clientes | BarberBaires')

@section('content')
    {{-- Pestañas a la izquierda; total y nuevos del mes a la derecha --}}
    <div class="clientes-barra">
        <nav class="pestanas" aria-label="Filtrar clientes">
            <a href="{{ route('clientes.index', array_filter(['buscar' => request('buscar')])) }}" class="pestana"
               @if ($pestana === 'todos') aria-current="page" @endif>
                Todos <span class="cuenta">{{ $totales['todos'] }}</span>
            </a>
            <a href="{{ route('clientes.index', array_filter(['pestana' => 'frecuentes', 'buscar' => request('buscar')])) }}" class="pestana"
               @if ($pestana === 'frecuentes') aria-current="page" @endif
               title="Clientes con {{ App\Models\Cliente::VISITAS_FRECUENTE }} visitas o más">
                Frecuentes <span class="cuenta">{{ $totales['frecuentes'] }}</span>
            </a>
        </nav>

        <p class="clientes-totales">
            <span class="numero">{{ $totales['todos'] }}</span> clientes
            <span aria-hidden="true">·</span>
            <span class="numero">{{ $totales['nuevos_del_mes'] }}</span> nuevos este mes
        </p>
    </div>

    <div class="clientes-encabezado">
        <h1 class="titulo-pantalla">Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="btn-bb btn-bb-primario">
            <x-icono nombre="mas" /> Nuevo cliente
        </a>
    </div>

    @if (request()->filled('buscar'))
        <p class="clientes-busqueda">
            Resultados para <strong>"{{ request('buscar') }}"</strong>
            <a href="{{ route('clientes.index', $pestana === 'frecuentes' ? ['pestana' => 'frecuentes'] : []) }}">Limpiar búsqueda</a>
        </p>
    @endif

    <div class="tabla-bb">
        <table>
            <thead>
                <tr>
                    <th scope="col"><span class="visually-hidden">Iniciales</span></th>
                    <th scope="col">Cliente</th>
                    <th scope="col">Celular</th>
                    <th scope="col">Email</th>
                    <th scope="col" class="text-end">Visitas</th>
                    <th scope="col">Próximo turno</th>
                    <th scope="col">Operación</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clientes as $cliente)
                    <tr>
                        <td>
                            <span class="iniciales" aria-hidden="true">{{ $cliente->iniciales() }}</span>
                        </td>
                        <td>
                            <a href="{{ route('clientes.show', $cliente) }}" class="cliente-nombre">{{ $cliente->nombre }}</a>
                            <div class="cliente-desde">Desde {{ $cliente->created_at->translatedFormat('M Y') }}</div>
                        </td>
                        <td class="text-nowrap">{{ $cliente->telefono }}</td>
                        <td>{{ $cliente->email ?? '—' }}</td>
                        <td class="text-end numero cliente-visitas">{{ $cliente->visitas }}</td>
                        <td class="text-nowrap">
                            @if ($cliente->proximoTurno)
                                {{ $cliente->proximoTurno->fecha->format('d/m') }}
                                <span class="numero">{{ $cliente->proximoTurno->horaCorta() }}</span>
                            @else
                                <span class="text-body-secondary">—</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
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
                        <td>
                            <a href="{{ route('turnos.create', ['cliente_id' => $cliente->id]) }}" class="btn-bb btn-bb-negro btn-bb-chico">
                                Dar turno
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="vacio">
                            @if (request()->filled('buscar'))
                                No hay clientes que coincidan con "{{ request('buscar') }}"
                            @elseif ($pestana === 'frecuentes')
                                Todavía no hay clientes con {{ App\Models\Cliente::VISITAS_FRECUENTE }} visitas o más
                            @else
                                Todavía no hay clientes cargados
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $clientes->links() }}
@endsection
