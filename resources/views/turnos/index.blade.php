@extends('layouts.app')

@section('title', 'Turnos')

@section('content')
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="mb-0">Turnos</h1>
        <a href="{{ route('turnos.create') }}" class="btn btn-dark">Nuevo turno</a>
    </div>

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
                        <td colspan="6" class="text-center text-body-secondary py-4">Todavía no hay turnos cargados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
