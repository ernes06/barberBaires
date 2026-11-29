@extends('layouts.app')

@section('title', 'Turnos')

@section('content')
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="mb-0">Turnos</h1>
        <a href="{{ route('turnos.create') }}" class="btn btn-dark">Nuevo turno</a>
    </div>

    {{-- Filtros: se envían por GET, así quedan en la URL y la paginación los conserva --}}
    <form action="{{ route('turnos.index') }}" method="GET" class="row g-2 align-items-end mb-4">
        <div class="col-sm-6 col-lg-3">
            <label for="cuando" class="form-label">Cuándo</label>
            <select id="cuando" name="cuando" class="form-select">
                <option value="proximos" @selected($cuando === 'proximos')>Próximos</option>
                <option value="pasados" @selected($cuando === 'pasados')>Pasados</option>
                <option value="todos" @selected($cuando === 'todos')>Todos</option>
            </select>
        </div>
        <div class="col-sm-6 col-lg-3">
            <label for="fecha" class="form-label">Fecha puntual</label>
            <input type="date" id="fecha" name="fecha" value="{{ request('fecha') }}" class="form-control">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label for="estado" class="form-label">Estado</label>
            <select id="estado" name="estado" class="form-select">
                <option value="">Todos</option>
                @foreach (App\Models\Turno::ESTADOS as $clave => $nombre)
                    <option value="{{ $clave }}" @selected(request('estado') === $clave)>{{ $nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-lg-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-dark">Filtrar</button>
            <a href="{{ route('turnos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($turnos as $turno)
                    <tr>
                        <td>{{ $turno->fecha->format('d/m/Y') }}</td>
                        <td>{{ $turno->horaCorta() }}</td>
                        <td>
                            <a href="{{ route('clientes.show', $turno->cliente) }}">{{ $turno->cliente->nombre }}</a>
                        </td>
                        <td>{{ $turno->nombreServicio() }}</td>
                        <td>
                            <span class="badge {{ $turno->colorEstado() }}">{{ $turno->nombreEstado() }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('turnos.show', $turno) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                            @include('turnos._acciones_estado')
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-body-secondary py-4">No hay turnos con estos filtros</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $turnos->links() }}
@endsection
