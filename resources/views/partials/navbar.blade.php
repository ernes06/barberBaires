<nav class="navbar navbar-expand-md bg-dark mb-4" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('inicio') }}">BarberBaires</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPrincipal"
            aria-controls="navbarPrincipal" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPrincipal">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}"
                        @if (request()->routeIs('inicio')) aria-current="page" @endif href="{{ route('inicio') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('turnos.hoy') ? 'active' : '' }}"
                        @if (request()->routeIs('turnos.hoy')) aria-current="page" @endif href="{{ route('turnos.hoy') }}">Hoy</a>
                </li>
                {{-- turnos.hoy también entra en turnos.*, por eso se excluye --}}
                @php($enTurnos = request()->routeIs('turnos.*') && ! request()->routeIs('turnos.hoy'))
                <li class="nav-item">
                    <a class="nav-link {{ $enTurnos ? 'active' : '' }}"
                        @if ($enTurnos) aria-current="page" @endif href="{{ route('turnos.index') }}">Turnos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}"
                        @if (request()->routeIs('clientes.*')) aria-current="page" @endif href="{{ route('clientes.index') }}">Clientes</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
