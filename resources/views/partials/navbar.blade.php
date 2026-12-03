{{-- Barra superior del panel: logo, buscador de clientes y usuario. Solo se muestra con la sesión iniciada. --}}
<header class="panel-topbar">
    <a class="logo" href="{{ route('turnos.hoy') }}">
        <img src="{{ asset('img/logo-sobre-negro.svg') }}" alt="Barber Baires: ir a Hoy" width="111" height="44">
    </a>

    <form action="{{ route('clientes.index') }}" method="GET" class="buscador-oscuro" role="search">
        <x-icono nombre="buscar" />
        <input type="search" name="buscar" value="{{ request()->routeIs('clientes.index') ? request('buscar') : '' }}"
               placeholder="Buscar cliente, teléfono o email" aria-label="Buscar clientes">
    </form>

    <div class="usuario">
        <span class="avatar" aria-hidden="true">{{ collect(explode(' ', auth()->user()->name))->take(2)->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))->implode('') }}</span>
        <div class="usuario-texto">
            <div class="usuario-nombre">{{ auth()->user()->name }}</div>
            <div class="usuario-rol">Barbero</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-icono" aria-label="Cerrar sesión" title="Cerrar sesión">
                <x-icono nombre="salir" />
            </button>
        </form>
    </div>
</header>
