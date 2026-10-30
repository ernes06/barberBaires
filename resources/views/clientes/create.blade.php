@extends('layouts.app')

@section('title', 'Nuevo cliente')

@section('content')
    <h1 class="my-4">Nuevo cliente</h1>

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf

        @include('clientes._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Guardar</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection
