@extends('layouts.app')

@section('title', 'Nuevo turno | BarberBaires')

@section('content')
    <div class="clientes-encabezado angosto">
        <div>
            <p class="eyebrow mb-1"><a href="{{ route('turnos.index') }}">Turnos</a></p>
            <h1 class="titulo-pantalla">Nuevo turno</h1>
        </div>
    </div>

    <form action="{{ route('turnos.store') }}" method="POST" class="panel-form">
        @csrf

        @include('turnos._form')

        <div class="panel-form-pie">
            <a href="{{ url()->previous() === url()->current() ? route('turnos.index') : url()->previous() }}" class="btn-bb btn-bb-linea">Cancelar</a>
            <button type="submit" class="btn-bb btn-bb-primario">Guardar turno</button>
        </div>
    </form>
@endsection
