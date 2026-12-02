@extends('layouts.app')

@section('title', 'Hoy | BarberBaires')

@php
    use App\Models\Turno;
    use App\Support\Fecha;

    // los links de los chips y las flechas conservan el día y el filtro elegidos
    $esHoy = $fecha->isToday();
    $urlDia = fn ($dia) => route('turnos.hoy', array_filter(['fecha' => $dia->isToday() ? null : $dia->format('Y-m-d'), 'estado' => $estado]));
    $urlEstado = fn ($nuevo) => route('turnos.hoy', array_filter(['fecha' => $esHoy ? null : $fecha->format('Y-m-d'), 'estado' => $nuevo]));
    $chips = [null => 'Todos', 'pendiente' => 'Pendientes', 'completado' => 'Atendidos', 'ausente' => 'Ausentes'];
@endphp

@section('content')
    <div class="hoy-encabezado">
        <div class="hoy-fecha">
            <a href="{{ $urlDia($anterior) }}" class="btn-flecha" aria-label="Día anterior: {{ Fecha::larga($anterior) }}">
                <x-icono nombre="izquierda" />
            </a>
            <h1 class="titulo-hoy">
                <span class="visually-hidden">Turnos del </span>
                {{ mb_strtoupper(Fecha::dia($fecha)) }}
                <span class="titulo-hoy-numero">{{ $fecha->format('d') }}</span>
                {{ mb_strtoupper(Fecha::mes($fecha)) }}
            </h1>
            <a href="{{ $urlDia($siguiente) }}" class="btn-flecha" aria-label="Día siguiente: {{ Fecha::larga($siguiente) }}">
                <x-icono nombre="derecha" />
            </a>
            @unless ($esHoy)
                <a href="{{ route('turnos.hoy') }}" class="hoy-volver">Volver a hoy</a>
            @endunless
        </div>

        <div class="hoy-acciones">
            <p class="hoy-resumen">
                {{ $resumen['turnos'] }} {{ $resumen['turnos'] === 1 ? 'turno' : 'turnos' }}
                · {{ $resumen['atendidos'] }} {{ $resumen['atendidos'] === 1 ? 'atendido' : 'atendidos' }}
                · {{ $resumen['libres'] }} {{ $resumen['libres'] === 1 ? 'lugar libre' : 'lugares libres' }}
            </p>
            <a href="{{ route('turnos.create', $fecha->gte(today()) ? ['fecha' => $fecha->format('Y-m-d')] : []) }}"
               class="btn-bb btn-bb-primario">
                <x-icono nombre="mas" /> Nuevo turno
            </a>
        </div>
    </div>

    <nav class="pestanas hoy-chips" aria-label="Filtrar por estado">
        @foreach ($chips as $clave => $nombre)
            <a href="{{ $urlEstado($clave ?: null) }}" class="pestana"
               @if ($estado === ($clave ?: null)) aria-current="page" @endif>{{ $nombre }}</a>
        @endforeach
    </nav>

    @unless (Turno::abiertoEl($fecha))
        <p class="aviso">Este día la barbería está cerrada (abre de martes a sábado).</p>
    @endunless

    <div class="agenda">
        @foreach ($columnas as $columna)
            @php
                $visibles = $estado ? $columna['turnos']->where('estado', $estado) : $columna['turnos'];
                $activos = $columna['turnos']->where('estado', '!=', 'cancelado');
            @endphp
            <section class="agenda-columna" aria-labelledby="barbero-{{ $loop->index }}">
                <header class="agenda-cabecera">
                    <h2 id="barbero-{{ $loop->index }}">{{ $columna['titulo'] }}</h2>
                    <span>
                        {{ $activos->count() }} {{ $activos->count() === 1 ? 'turno' : 'turnos' }}
                        · {{ $activos->where('estado', 'completado')->count() }} atendidos
                    </span>
                </header>

                @forelse ($visibles as $turno)
                    <article class="tarjeta-turno {{ $turno->estaPendiente() ? '' : 'resuelto' }}">
                        <div class="tarjeta-turno-arriba">
                            <span class="numero tarjeta-turno-hora">{{ $turno->horaCorta() }}</span>
                            @include('turnos._estado')
                        </div>
                        <a href="{{ route('turnos.show', $turno) }}" class="tarjeta-turno-cliente">{{ $turno->cliente->nombre }}</a>
                        <div class="tarjeta-turno-servicio">{{ $turno->nombreServicio() }} · {{ $turno->duracion() }} min</div>

                        @if ($turno->estaPendiente())
                            <div class="tarjeta-turno-botones">
                                <form action="{{ route('turnos.completar', $turno) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-bb btn-bb-negro">Atendido</button>
                                </form>
                                <form action="{{ route('turnos.ausente', $turno) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-bb btn-bb-linea">Ausente</button>
                                </form>
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="agenda-vacia">{{ $estado ? 'Ningún turno con este estado' : 'Sin turnos' }}</p>
                @endforelse

                @if (! $estado && count($columna['libres']))
                    <div class="agenda-libre">
                        Libre · {{ collect($columna['libres'])->join(', ', ' y ') }}
                    </div>
                @endif
            </section>
        @endforeach
    </div>
@endsection
