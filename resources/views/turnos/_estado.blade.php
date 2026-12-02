{{-- Pill del estado de un turno: símbolo + texto, nunca solo color. Recibe $turno. --}}
<span class="pill {{ $turno->clasePill() }}"><span aria-hidden="true">{{ $turno->simboloEstado() }}</span> {{ $turno->nombreEstado() }}</span>
