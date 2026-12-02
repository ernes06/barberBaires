{{-- Menú lateral del panel. El link de la sección actual lleva aria-current, que el CSS usa para marcarlo. --}}
@php
    // turnos.hoy también entra en turnos.*, por eso se excluye de Turnos
    $enHoy = request()->routeIs('turnos.hoy');
    $enTurnos = request()->routeIs('turnos.*') && ! $enHoy;
    $enClientes = request()->routeIs('clientes.*');
@endphp

<nav class="panel-menu" aria-label="Menú principal">
    <a href="{{ route('turnos.hoy') }}" @if ($enHoy) aria-current="page" @endif>
        <x-icono nombre="reloj" /> Hoy
    </a>
    <a href="{{ route('turnos.index') }}" @if ($enTurnos) aria-current="page" @endif>
        <x-icono nombre="calendario" /> Turnos
    </a>
    <a href="{{ route('clientes.index') }}" @if ($enClientes) aria-current="page" @endif>
        <x-icono nombre="clientes" /> Clientes
    </a>
    <a href="{{ route('inicio') }}" class="al-fondo" @if (request()->routeIs('inicio')) aria-current="page" @endif>
        <x-icono nombre="sitio" /> Ver sitio
    </a>
</nav>
