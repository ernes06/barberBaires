{{--
    Ícono lineal estilo Lucide: <x-icono nombre="users" />
    Es decorativo (aria-hidden): el texto o el aria-label del botón dicen qué hace.
--}}
@props(['nombre'])

<svg {{ $attributes->merge(['class' => 'icono']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.8" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true" focusable="false">
    @switch($nombre)
        @case('reloj')
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
            @break
        @case('calendario')
            <path d="M3 5h18v16H3zM3 10h18M8 3v4M16 3v4"/>
            @break
        @case('clientes')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            @break
        @case('sitio')
            <path d="M15 3h6v6M10 14 21 3M18 13v8H3V6h8"/>
            @break
        @case('buscar')
            <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
            @break
        @case('historial')
            <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>
            @break
        @case('editar')
            <path d="M17 3l4 4L8 20H4v-4z"/>
            @break
        @case('borrar')
            <path d="M3 6h18M19 6v15H5V6M8 6V3h8v3M10 11v6M14 11v6"/>
            @break
        @case('mas')
            <path d="M5 12h14M12 5v14"/>
            @break
        @case('izquierda')
            <path d="m15 18-6-6 6-6"/>
            @break
        @case('derecha')
            <path d="m9 18 6-6-6-6"/>
            @break
        @case('flecha')
            <path d="M5 12h14M13 6l6 6-6 6"/>
            @break
        @case('flecha-izquierda')
            <path d="M19 12H5M11 6l-6 6 6 6"/>
            @break
        @case('tijera')
            <circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.12 15.88M14.47 14.48 20 20M8.12 8.12 12 12"/>
            @break
        @case('cerrar')
            <path d="M18 6 6 18M6 6l12 12"/>
            @break
        @case('subir')
            <path d="M12 15V3M7 8l5-5 5 5M3 15v6h18v-6"/>
            @break
        @case('bajar')
            <path d="M12 3v12M7 10l5 5 5-5M3 15v6h18v-6"/>
            @break
        @case('salir')
            <path d="M9 21H3V3h6M16 17l5-5-5-5M21 12H9"/>
            @break
    @endswitch
</svg>
