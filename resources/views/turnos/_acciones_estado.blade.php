{{-- Botones Atendido, Ausente y Cancelar de un turno pendiente. Recibe $turno. --}}
@if ($turno->estaPendiente())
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

    <form action="{{ route('turnos.cancelar', $turno) }}" method="POST"
          onsubmit="return confirm('¿Seguro que querés cancelar este turno?')">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn-bb btn-bb-linea">Cancelar turno</button>
    </form>
@endif
