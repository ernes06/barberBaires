@extends('layouts.sitio')

@section('title', 'Acceso barberos | '.config('barberia.nombre'))

@section('content')
    <div class="reserva-fondo">
        <div class="login">
            <a href="{{ route('inicio') }}" class="home-logo login-logo">
                <img src="{{ asset('img/logo.svg') }}" alt="{{ config('barberia.nombre') }}" width="203" height="80">
            </a>

            @include('partials.alertas')

            <form action="{{ route('login.store') }}" method="POST" class="reserva login-caja">
                @csrf

                <h1 class="reserva-titulo">Acceso barberos</h1>

                <div>
                    <label for="email" class="reserva-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username"
                           class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="password" class="reserva-label">Contraseña</label>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                           class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check">
                    <input type="checkbox" id="recordarme" name="recordarme" value="1" class="form-check-input"
                           @checked(old('recordarme'))>
                    <label for="recordarme" class="form-check-label">Recordarme</label>
                </div>

                <button type="submit" class="btn-bb btn-bb-primario btn-bb-grande w-100">Ingresar</button>
            </form>

            <a href="{{ route('inicio') }}" class="volver"><x-icono nombre="flecha-izquierda" /> Volver al sitio</a>
        </div>
    </div>
@endsection
