<nav class="navbar navbar-expand-md bg-dark mb-4" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">BarberBaires</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPrincipal"
            aria-controls="navbarPrincipal" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPrincipal">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                        @if (request()->is('/')) aria-current="page" @endif href="{{ url('/') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('turnos*') ? 'active' : '' }}"
                        @if (request()->is('turnos*')) aria-current="page" @endif href="{{ url('/turnos') }}">Turnos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('clientes*') ? 'active' : '' }}"
                        @if (request()->is('clientes*')) aria-current="page" @endif href="{{ url('/clientes') }}">Clientes</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
