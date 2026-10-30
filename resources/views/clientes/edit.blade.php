@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')
    <h1 class="my-4">Editar cliente</h1>

    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
        @csrf
        @method('PUT')

        @include('clientes._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Guardar cambios</button>
            <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection
