{{-- Campos del turno, compartidos por create y edit. Las dos vistas pasan $turno (en create, uno vacío o con datos elegidos), $clientes y $barberos. --}}
@php use App\Models\Turno; @endphp

<div class="form-grilla">
    <div class="form-campo-ancho">
        <label for="cliente_id" class="form-label">Cliente</label>
        <select id="cliente_id" name="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror" required>
            <option value="">Elegí un cliente…</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected(old('cliente_id', $turno->cliente_id) == $cliente->id)>
                    {{ $cliente->nombre }} ({{ $cliente->telefono }})
                </option>
            @endforeach
        </select>
        @error('cliente_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="barbero_id" class="form-label">Barbero</label>
        <select id="barbero_id" name="barbero_id" class="form-select @error('barbero_id') is-invalid @enderror" required>
            <option value="">Elegí un barbero…</option>
            @foreach ($barberos as $barbero)
                <option value="{{ $barbero->id }}" @selected(old('barbero_id', $turno->barbero_id) == $barbero->id)>{{ $barbero->nombre }}</option>
            @endforeach
        </select>
        @error('barbero_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="servicio" class="form-label">Servicio</label>
        <select id="servicio" name="servicio" class="form-select @error('servicio') is-invalid @enderror" required>
            <option value="">Elegí un servicio…</option>
            @foreach (Turno::SERVICIOS as $clave => $servicio)
                <option value="{{ $clave }}" @selected(old('servicio', $turno->servicio) === $clave)>
                    {{ $servicio['nombre'] }} · {{ $servicio['duracion'] }} min · {{ Turno::pesos($servicio['precio']) }}
                </option>
            @endforeach
        </select>
        @error('servicio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="fecha" class="form-label">Fecha</label>
        <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $turno->fecha?->format('Y-m-d')) }}"
               min="{{ today()->format('Y-m-d') }}" aria-describedby="fecha-ayuda"
               class="form-control @error('fecha') is-invalid @enderror" required>
        <div id="fecha-ayuda" class="form-text">Abrimos de martes a sábado.</div>
        @error('fecha')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="hora" class="form-label">Hora</label>
        <select id="hora" name="hora" class="form-select @error('hora') is-invalid @enderror" required>
            <option value="">Elegí una hora…</option>
            @foreach (Turno::HORARIOS as $hora)
                <option value="{{ $hora }}" @selected(old('hora', $turno->horaCorta()) === $hora)>{{ $hora }}</option>
            @endforeach
        </select>
        @error('hora')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-campo-ancho">
        <label for="notas" class="form-label">Notas <span class="text-body-secondary fw-normal">(opcional)</span></label>
        <textarea id="notas" name="notas" rows="3" maxlength="1000"
                  class="form-control @error('notas') is-invalid @enderror">{{ old('notas', $turno->notas) }}</textarea>
        @error('notas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
