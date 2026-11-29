@extends('layouts.app')

@section('title', 'Editar turno')

@section('content')
    <h1 class="my-4">Editar turno</h1>

    <form action="{{ route('turnos.update', $turno) }}" method="POST">
        @csrf
        @method('PUT')

        @include('turnos._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Guardar cambios</button>
            <a href="{{ route('turnos.show', $turno) }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection
