@extends('layouts.app')

@section('title', 'Nuevo turno')

@section('content')
    <h1 class="my-4">Nuevo turno</h1>

    <form action="{{ route('turnos.store') }}" method="POST">
        @csrf

        @include('turnos._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Guardar</button>
            <a href="{{ route('turnos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection
