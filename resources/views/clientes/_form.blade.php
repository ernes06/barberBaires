{{-- Campos del cliente, compartidos por create y edit. En create no existe $cliente, por eso el "?? ''". --}}
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre ?? '') }}"
           class="form-control @error('nombre') is-invalid @enderror" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="telefono" class="form-label">Teléfono</label>
    <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" maxlength="20"
           class="form-control @error('telefono') is-invalid @enderror" required>
    @error('telefono')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email <span class="text-body-secondary">(opcional)</span></label>
    <input type="email" id="email" name="email" value="{{ old('email', $cliente->email ?? '') }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
