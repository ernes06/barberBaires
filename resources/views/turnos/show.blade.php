@extends('layouts.app')

@section('title', 'Turno')

@section('content')
    <div class="card my-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h1 class="card-title h3 mb-0">Turno del {{ $turno->fecha->format('d/m/Y') }} a las {{ $turno->horaCorta() }}</h1>
                <span class="badge {{ $turno->colorEstado() }}">{{ $turno->nombreEstado() }}</span>
            </div>

            <dl class="row mb-0">
                <dt class="col-sm-3">Cliente</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('clientes.show', $turno->cliente) }}">{{ $turno->cliente->nombre }}</a>
                    <span class="text-body-secondary">({{ $turno->cliente->telefono }})</span>
                </dd>

                <dt class="col-sm-3">Servicio</dt>
                <dd class="col-sm-9">{{ $turno->nombreServicio() }}</dd>

                <dt class="col-sm-3">Notas</dt>
                <dd class="col-sm-9">{{ $turno->notas ?? '—' }}</dd>
            </dl>
        </div>
        <div class="card-footer d-flex flex-wrap gap-2 align-items-center">
            @include('turnos._acciones_estado')

            @if ($turno->estaPendiente())
                <a href="{{ route('turnos.edit', $turno) }}" class="btn btn-sm btn-dark">Editar</a>
            @endif
            <a href="{{ route('turnos.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>

            <form action="{{ route('turnos.destroy', $turno) }}" method="POST" class="ms-auto"
                  onsubmit="return confirm('¿Seguro que querés borrar este turno? No se puede deshacer.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
            </form>
        </div>
    </div>
@endsection
