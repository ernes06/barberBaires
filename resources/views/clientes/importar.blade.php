@extends('layouts.app')

@section('title', 'Importar clientes | BarberBaires')

@section('content')
    <div class="clientes-encabezado angosto">
        <div>
            <p class="eyebrow mb-1"><a href="{{ route('clientes.index') }}">Clientes</a></p>
            <h1 class="titulo-pantalla">Importar clientes</h1>
        </div>
    </div>

    <form action="{{ route('clientes.importar.store') }}" method="POST" enctype="multipart/form-data" class="panel-form">
        @csrf

        <p>Subí un archivo <strong>CSV</strong> (por ejemplo, guardado desde Excel como "CSV UTF-8") con tres columnas, en este orden:</p>
        <ol>
            <li><strong>nombre</strong> (obligatorio)</li>
            <li><strong>telefono</strong> (obligatorio, hasta 20 caracteres)</li>
            <li><strong>email</strong> (opcional; si está, no puede repetirse con otro cliente)</li>
        </ol>
        <p class="text-body-secondary">La primera fila puede tener los títulos de las columnas. El separador puede ser coma o punto y coma. Las filas con errores no se importan y te avisamos cuáles fueron.</p>

        <label for="archivo" class="form-label">Archivo</label>
        <input type="file" id="archivo" name="archivo" accept=".csv,text/csv"
               class="form-control @error('archivo') is-invalid @enderror" required>
        @error('archivo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="panel-form-pie">
            <a href="{{ route('clientes.index') }}" class="btn-bb btn-bb-linea">Cancelar</a>
            <button type="submit" class="btn-bb btn-bb-primario"><x-icono nombre="subir" /> Importar</button>
        </div>
    </form>
@endsection
