{{-- Campos del turno, compartidos por create y edit. Las dos vistas pasan $turno (en create, uno vacío) y $clientes. --}}
<div class="mb-3">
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

<div class="row">
    <div class="col-sm-6 mb-3">
        <label for="fecha" class="form-label">Fecha</label>
        <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $turno->fecha?->format('Y-m-d')) }}"
               min="{{ today()->format('Y-m-d') }}"
               class="form-control @error('fecha') is-invalid @enderror" required>
        @error('fecha')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-sm-6 mb-3">
        <label for="hora" class="form-label">Hora</label>
        <select id="hora" name="hora" class="form-select @error('hora') is-invalid @enderror" required>
            <option value="">Elegí una hora…</option>
            @foreach (App\Models\Turno::HORARIOS as $hora)
                <option value="{{ $hora }}" @selected(old('hora', $turno->horaCorta()) === $hora)>{{ $hora }}</option>
            @endforeach
        </select>
        @error('hora')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="servicio" class="form-label">Servicio</label>
    <select id="servicio" name="servicio" class="form-select @error('servicio') is-invalid @enderror" required>
        <option value="">Elegí un servicio…</option>
        @foreach (App\Models\Turno::SERVICIOS as $clave => $nombre)
            <option value="{{ $clave }}" @selected(old('servicio', $turno->servicio) === $clave)>{{ $nombre }}</option>
        @endforeach
    </select>
    @error('servicio')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="notas" class="form-label">Notas <span class="text-body-secondary">(opcional)</span></label>
    <textarea id="notas" name="notas" rows="3" maxlength="1000"
              class="form-control @error('notas') is-invalid @enderror">{{ old('notas', $turno->notas) }}</textarea>
    @error('notas')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
