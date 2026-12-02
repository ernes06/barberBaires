@extends('layouts.app')

@section('title', 'Editar turno | BarberBaires')

@section('content')
    <div class="clientes-encabezado angosto">
        <div>
            <p class="eyebrow mb-1"><a href="{{ route('turnos.show', $turno) }}">Turno de {{ $turno->cliente->nombre }}</a></p>
            <h1 class="titulo-pantalla">Editar turno</h1>
        </div>
    </div>

    <form action="{{ route('turnos.update', $turno) }}" method="POST" class="panel-form">
        @csrf
        @method('PUT')

        @include('turnos._form')

        <div class="panel-form-pie">
            <a href="{{ route('turnos.show', $turno) }}" class="btn-bb btn-bb-linea">Cancelar</a>
            <button type="submit" class="btn-bb btn-bb-primario">Guardar cambios</button>
        </div>
    </form>
@endsection
