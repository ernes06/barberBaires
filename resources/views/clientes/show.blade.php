@extends('layouts.app')

@section('title', $cliente->nombre)

@section('content')
    <div class="card my-4">
        <div class="card-body">
            <h1 class="card-title h3">{{ $cliente->nombre }}</h1>

            <dl class="row mb-0">
                <dt class="col-sm-3">Teléfono</dt>
                <dd class="col-sm-9">{{ $cliente->telefono }}</dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $cliente->email ?? '—' }}</dd>

                <dt class="col-sm-3">Cliente desde</dt>
                <dd class="col-sm-9">{{ $cliente->created_at->format('d/m/Y') }}</dd>
            </dl>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-dark">Editar</a>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>

            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="ms-auto"
                  data-confirm="¿Seguro que querés borrar a {{ $cliente->nombre }}?"
                  onsubmit="return confirm(this.dataset.confirm)">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Borrar</button>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Turnos</h2>
        <a href="{{ route('turnos.create', ['cliente_id' => $cliente->id]) }}" class="btn btn-dark">Nuevo turno</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Servicio</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cliente->turnos->sortByDesc(fn ($turno) => $turno->fecha->format('Y-m-d') . ' ' . $turno->hora) as $turno)
                    <tr>
                        <td>{{ $turno->fecha->format('d/m/Y') }}</td>
                        <td>{{ $turno->horaCorta() }}</td>
                        <td>{{ $turno->nombreServicio() }}</td>
                        <td>
                            <span class="badge {{ $turno->colorEstado() }}">{{ $turno->nombreEstado() }}</span>
                        </td>
                        <td>
                            <a href="{{ route('turnos.show', $turno) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary py-4">Este cliente todavía no tiene turnos</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
