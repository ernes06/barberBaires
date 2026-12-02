{{-- Campos del cliente, compartidos por create y edit. En create no existe $cliente, por eso el "?? ''". --}}
<div class="form-grilla">
    <div class="form-campo-ancho">
        <label for="nombre" class="form-label">Nombre y apellido</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre ?? '') }}" autocomplete="name"
               class="form-control @error('nombre') is-invalid @enderror" required>
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="telefono" class="form-label">Celular</label>
        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" maxlength="20"
               placeholder="11 1234-5678" autocomplete="tel"
               class="form-control @error('telefono') is-invalid @enderror" required>
        @error('telefono')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="email" class="form-label">Email <span class="text-body-secondary fw-normal">(opcional)</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $cliente->email ?? '') }}" autocomplete="email"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
