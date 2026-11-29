@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="mb-0">Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="btn btn-dark">Nuevo cliente</a>
    </div>

    <form action="{{ route('clientes.index') }}" method="GET" class="d-flex gap-2 mb-4" role="search">
        <input type="search" name="buscar" value="{{ request('buscar') }}" class="form-control"
               placeholder="Buscar por nombre, teléfono o email" aria-label="Buscar clientes">
        <button type="submit" class="btn btn-outline-dark">Buscar</button>
        @if (request()->filled('buscar'))
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Próximo turno</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->nombre }}</td>
                        <td>{{ $cliente->telefono }}</td>
                        <td>{{ $cliente->email ?? '—' }}</td>
                        <td>
                            @if ($cliente->proximoTurno)
                                {{ $cliente->proximoTurno->fecha->format('d/m/Y') }} {{ $cliente->proximoTurno->horaCorta() }}
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary py-4">
                            @if (request()->filled('buscar'))
                                No hay clientes que coincidan con "{{ request('buscar') }}"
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
