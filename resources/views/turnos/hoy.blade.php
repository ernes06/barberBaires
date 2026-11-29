@extends('layouts.app')

@section('title', 'Turnos de hoy')

@section('content')
    <div class="d-flex justify-content-between align-items-center my-4">
        <div>
            <h1 class="mb-0">Turnos de hoy</h1>
            <p class="text-body-secondary mb-0">{{ ucfirst(today()->translatedFormat('l j \d\e F')) }}</p>
        </div>
        <a href="{{ route('turnos.create') }}" class="btn btn-dark">Nuevo turno</a>
    </div>

    {{-- Resumen: cuántos turnos hay en cada estado --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach (App\Models\Turno::ESTADOS as $clave => $nombre)
            <span class="badge fs-6 {{ App\Models\Turno::COLORES_ESTADO[$clave] }}">
                {{ $nombre }}: {{ $cantidades[$clave] ?? 0 }}
            </span>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Hora</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Notas</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($turnos as $turno)
                    <tr>
                        <td class="fw-bold">{{ $turno->horaCorta() }}</td>
                        <td>
                            <a href="{{ route('clientes.show', $turno->cliente) }}">{{ $turno->cliente->nombre }}</a>
                            <div class="small text-body-secondary">{{ $turno->cliente->telefono }}</div>
                        </td>
                        <td>{{ $turno->nombreServicio() }}</td>
                        <td class="small">{{ $turno->notas ?? '—' }}</td>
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
                        <td colspan="6" class="text-center text-body-secondary py-4">Hoy no hay turnos</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
