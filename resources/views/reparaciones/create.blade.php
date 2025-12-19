@extends('layouts.app')

@section('titulo', 'Nueva Reparación')

@section('contenido')

    <h1>Nueva Reparación</h1>

    <form action="{{ route('reparaciones.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Tipo de bicicleta *</label>
            <input type="text" name="tipo_bicicleta" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Marca *</label>
            <input type="text" name="marca" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Reparación requerida *</label>
            <textarea name="reparacion" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre del dueño *</label>
            <input type="text" name="dueno" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono *</label>
            <input type="text" name="telefono" class="form-control" required>
        </div>

        <a href="{{ route('reparaciones.index') }}" class="btn btn-secondary">
            Cancelar
        </a>
        <button type="submit" class="btn btn-primary">
            Guardar
        </button>
    </form>

@endsection
