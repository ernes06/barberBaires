@extends('layouts.app')

@section('title', 'Inicio | BarberBaires')

@section('content')
    <div class="py-5 text-center">
        <h1 class="display-5 fw-bold">BarberBaires</h1>
        <p class="lead text-body-secondary mb-4">Gestión de turnos y clientes de la barbería.</p>

        <div class="d-flex gap-2 justify-content-center">
            <a href="{{ route('turnos.index') }}" class="btn btn-dark btn-lg">Ver turnos</a>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-dark btn-lg">Ver clientes</a>
        </div>
    </div>
@endsection
