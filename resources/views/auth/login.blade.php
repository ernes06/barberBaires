@extends('layouts.app')

@section('title', 'Ingresar | BarberBaires')

@section('content')
    <div class="row justify-content-center">
        <div class="col-sm-10 col-md-6 col-lg-4">
            <div class="card my-5">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-center">Ingresar</h1>

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username"
                                   class="form-control @error('email') is-invalid @enderror" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" name="password" autocomplete="current-password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" id="recordarme" name="recordarme" value="1" class="form-check-input"
                                   @checked(old('recordarme'))>
                            <label for="recordarme" class="form-check-label">Recordarme</label>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Ingresar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
