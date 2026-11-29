{{-- Botones Completar y Cancelar de un turno pendiente. Recibe $turno. --}}
@if ($turno->estaPendiente())
    <form action="{{ route('turnos.completar', $turno) }}" method="POST" class="d-inline">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-sm btn-success">Completar</button>
    </form>

    <form action="{{ route('turnos.cancelar', $turno) }}" method="POST" class="d-inline"
          onsubmit="return confirm('¿Seguro que querés cancelar este turno?')">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-sm btn-outline-danger">Cancelar</button>
    </form>
@endif
