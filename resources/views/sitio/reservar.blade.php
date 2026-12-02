@extends('layouts.sitio')

@section('title', 'Reservá tu turno | '.config('barberia.nombre'))

@php
    use App\Models\Turno;

    $barberoElegido = old('barbero_id', request('barbero'));
    $servicioElegido = old('servicio', request('servicio'));
    $urlMes = fn ($mes) => route('reserva', array_filter(['mes' => $mes->format('Y-m'), 'barbero' => $barberoElegido, 'servicio' => $servicioElegido]));
@endphp

@section('content')
    <div class="reserva-fondo">
        <form action="{{ route('reserva.store') }}" method="POST" class="reserva" id="reserva" novalidate>
            @csrf

            <header class="reserva-header">
                <span class="reserva-sello" aria-hidden="true"><x-icono nombre="tijera" /></span>
                <div>
                    <h1 class="reserva-titulo">Reservá tu turno</h1>
                    <p class="reserva-subtitulo">{{ config('barberia.nombre') }} · {{ config('barberia.direccion') }}, Palermo · {{ config('barberia.dias') }}, {{ config('barberia.horario') }}</p>
                </div>
                <a href="{{ route('inicio') }}" class="btn-icono reserva-cerrar" aria-label="Cerrar y volver al inicio"><x-icono nombre="cerrar" /></a>
            </header>

            @if ($errors->any())
                <div class="aviso aviso-error reserva-errores" role="alert">
                    <strong>Revisá estos datos:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="reserva-cuerpo">
                {{-- Columna izquierda: día y horario --}}
                <div class="reserva-col">
                    <fieldset>
                        <legend class="visually-hidden">Día</legend>
                        <div class="calendario-mes">
                            @if ($anterior)
                                <a href="{{ $urlMes($anterior) }}" class="btn-flecha btn-flecha-chica" aria-label="Mes anterior"><x-icono nombre="izquierda" /></a>
                            @else
                                <span class="btn-flecha btn-flecha-chica" aria-hidden="true" style="visibility: hidden"></span>
                            @endif
                            <span class="calendario-titulo">{{ mb_strtoupper($mes->translatedFormat('F Y')) }}</span>
                            @if ($siguiente)
                                <a href="{{ $urlMes($siguiente) }}" class="btn-flecha btn-flecha-chica" aria-label="Mes siguiente"><x-icono nombre="derecha" /></a>
                            @else
                                <span class="btn-flecha btn-flecha-chica" aria-hidden="true" style="visibility: hidden"></span>
                            @endif
                        </div>

                        <div class="calendario" role="radiogroup" aria-label="Día del turno">
                            @foreach (['LU', 'MA', 'MI', 'JU', 'VI', 'SÁ', 'DO'] as $dia)
                                <span class="calendario-dia-semana" aria-hidden="true">{{ $dia }}</span>
                            @endforeach

                            @foreach ($dias as $dia)
                                @php $valor = $dia['fecha']->format('Y-m-d'); @endphp
                                @if ($dia['habilitado'])
                                    <label class="calendario-dia {{ $dia['fecha']->isToday() ? 'es-hoy' : '' }}">
                                        <input type="radio" name="fecha" value="{{ $valor }}" class="visually-hidden"
                                               data-larga="{{ ucfirst($dia['fecha']->translatedFormat('l j \d\e F')) }}"
                                               data-corta="{{ $dia['fecha']->translatedFormat('l j') }}"
                                               @checked($elegido === $valor)>
                                        <span aria-hidden="true">{{ $dia['fecha']->day }}</span>
                                        <span class="visually-hidden">{{ $dia['fecha']->translatedFormat('l j \d\e F') }}</span>
                                    </label>
                                @else
                                    <span class="calendario-dia desactivado {{ $dia['del_mes'] ? '' : 'fuera' }} {{ $dia['fecha']->isToday() ? 'es-hoy' : '' }}" aria-hidden="true">{{ $dia['fecha']->day }}</span>
                                @endif
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset class="horarios-bloque">
                        <legend class="horarios-titulo">
                            <span>Horarios</span>
                            <span id="dia-elegido" class="horarios-dia"></span>
                        </legend>
                        <div class="horarios">
                            @foreach (Turno::HORARIOS as $hora)
                                <label class="horario">
                                    <input type="radio" name="hora" value="{{ $hora }}" class="visually-hidden" @checked(old('hora') === $hora)>
                                    <span class="numero">{{ $hora }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="horarios-nota">Tachados: ya ocupados. Domingos y lunes cerramos.</p>
                    </fieldset>
                </div>

                {{-- Columna derecha: servicio, barbero y datos --}}
                <div class="reserva-col reserva-col-datos">
                    <fieldset>
                        <legend class="reserva-label">Servicio<span class="text-naranja" aria-hidden="true">*</span> <span class="fw-normal text-body-secondary">· elegí uno</span></legend>
                        <div class="servicios-opciones">
                            @foreach (Turno::SERVICIOS as $clave => $servicio)
                                <label class="servicio-opcion">
                                    <input type="radio" name="servicio" value="{{ $clave }}"
                                           data-nombre="{{ $servicio['nombre'] }}" data-duracion="{{ $servicio['duracion'] }}" data-precio="{{ $servicio['precio'] }}"
                                           @checked($servicioElegido === $clave)>
                                    <span class="servicio-opcion-texto">
                                        <strong>{{ $servicio['nombre'] }}</strong>
                                        <small>{{ $servicio['duracion'] }} min</small>
                                    </span>
                                    <span class="numero servicio-opcion-precio">{{ Turno::pesos($servicio['precio']) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div>
                        <label for="barbero_id" class="reserva-label">Barbero</label>
                        <select id="barbero_id" name="barbero_id" class="form-select">
                            <option value="">Cualquiera, el primero libre</option>
                            @foreach ($barberos as $barbero)
                                <option value="{{ $barbero->id }}" @selected($barberoElegido == $barbero->id)>{{ $barbero->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="nombre" class="reserva-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" autocomplete="name" placeholder="Martín Gómez"
                               class="form-control @error('nombre') is-invalid @enderror" required>
                    </div>

                    <div>
                        <label for="whatsapp" class="reserva-label">WhatsApp</label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" autocomplete="tel" placeholder="11 1234-5678" maxlength="20"
                               class="form-control @error('whatsapp') is-invalid @enderror" required>
                    </div>
                </div>
            </div>

            <footer class="reserva-pie">
                <div>
                    <p id="resumen" class="reserva-resumen">Elegí día, horario y servicio.</p>
                    <p class="reserva-total" aria-live="polite">
                        <span class="reserva-total-label">Total</span>
                        <span id="total" class="numero">$ 0</span>
                    </p>
                </div>
                <div class="reserva-botones">
                    <a href="{{ route('inicio') }}" class="btn-bb btn-bb-linea">Cancelar</a>
                    <button type="submit" id="confirmar" class="btn-bb btn-bb-primario btn-bb-grande">Confirmar turno</button>
                </div>
            </footer>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Los turnos ocupados del mes: { "2026-12-03": { "1": [[600, 645], ...] } } (minutos desde las 0:00)
        const ocupados = @json($ocupados);
        const barberos = @json($barberos->pluck('id'));
        const cierre = {{ Turno::minutos(Turno::CIERRE) }};
        const hoy = @json(today()->format('Y-m-d'));
        const ahora = {{ Turno::minutos(now()->format('H:i')) }};

        const form = document.getElementById('reserva');
        const elegido = (nombre) => form.querySelector(`input[name="${nombre}"]:checked`);
        const minutos = (hora) => { const [h, m] = hora.split(':'); return h * 60 + Number(m); };
        const pesos = (monto) => '$ ' + monto.toLocaleString('es-AR');

        // ¿El barbero tiene libre ese rato? Dos intervalos se pisan si cada uno empieza antes de que termine el otro.
        function libre(fecha, barbero, inicio, fin) {
            return !((ocupados[fecha] || {})[barbero] || []).some(([a, b]) => inicio < b && a < fin);
        }

        function actualizar() {
            const fecha = elegido('fecha')?.value;
            const servicio = elegido('servicio');
            const duracion = servicio ? Number(servicio.dataset.duracion) : 30;
            const barbero = form.barbero_id.value;

            // tacha los horarios ocupados, los que ya pasaron y los que terminan después del cierre
            form.querySelectorAll('input[name="hora"]').forEach((input) => {
                const inicio = minutos(input.value);
                const fin = inicio + duracion;
                const disponible = fecha && fin <= cierre && !(fecha === hoy && inicio <= ahora)
                    && (barbero ? libre(fecha, barbero, inicio, fin) : barberos.some((id) => libre(fecha, id, inicio, fin)));
                input.disabled = !disponible;
                input.closest('.horario').classList.toggle('ocupado', !disponible);
                if (!disponible && input.checked) input.checked = false;
            });

            const dia = elegido('fecha');
            const hora = elegido('hora');
            document.getElementById('dia-elegido').textContent = dia ? dia.dataset.corta : '';
            document.getElementById('total').textContent = pesos(servicio ? Number(servicio.dataset.precio) : 0);
            document.getElementById('resumen').textContent = dia && hora && servicio
                ? `Turno: ${dia.dataset.larga}, ${hora.value} · ${servicio.dataset.nombre} · ${duracion} min`
                : 'Elegí día, horario y servicio.';

            const completo = dia && hora && servicio && form.nombre.value.trim() && form.whatsapp.value.trim();
            document.getElementById('confirmar').disabled = !completo;
        }

        form.addEventListener('change', actualizar);
        form.addEventListener('input', actualizar);
        actualizar();
    </script>
@endpush
