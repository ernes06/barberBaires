@extends('layouts.app')

@section('title', 'Nuevo cliente | BarberBaires')

@section('content')
    <div class="clientes-encabezado angosto">
        <div>
            <p class="eyebrow mb-1"><a href="{{ route('clientes.index') }}">Clientes</a></p>
            <h1 class="titulo-pantalla">Nuevo cliente</h1>
        </div>
    </div>

    <form action="{{ route('clientes.store') }}" method="POST" class="panel-form">
        @csrf

        @include('clientes._form')

        <div class="panel-form-pie">
            <a href="{{ route('clientes.index') }}" class="btn-bb btn-bb-linea">Cancelar</a>
            <button type="submit" class="btn-bb btn-bb-primario">Guardar cliente</button>
        </div>
    </form>
@endsection
