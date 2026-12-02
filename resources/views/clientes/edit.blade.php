@extends('layouts.app')

@section('title', 'Editar cliente | BarberBaires')

@section('content')
    <div class="clientes-encabezado angosto">
        <div>
            <p class="eyebrow mb-1"><a href="{{ route('clientes.show', $cliente) }}">{{ $cliente->nombre }}</a></p>
            <h1 class="titulo-pantalla">Editar cliente</h1>
        </div>
    </div>

    <form action="{{ route('clientes.update', $cliente) }}" method="POST" class="panel-form">
        @csrf
        @method('PUT')

        @include('clientes._form')

        <div class="panel-form-pie">
            <a href="{{ route('clientes.show', $cliente) }}" class="btn-bb btn-bb-linea">Cancelar</a>
            <button type="submit" class="btn-bb btn-bb-primario">Guardar cambios</button>
        </div>
    </form>
@endsection
