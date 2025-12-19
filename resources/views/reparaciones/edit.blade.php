@extends('layouts.app')

@section('titulo', 'Editar Reparación')

@section('contenido')

    <h1>Editar Reparación</h1>

    <form action="{{ route('reparaciones.update', $reparacione) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tipo de bicicleta *</label>
            <input type="text" name="tipo_bicicleta" class="form-control"
                   value="{{ $reparacione->tipo_bicicleta }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Marca *</label>
            <input type="text" name="marca" class="form-control"
                   value="{{ $reparacione->marca }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Reparación requerida *</label>
            <textarea name="reparacion" class="form-control" rows="3" required>{{ $reparacione->reparacion }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre del dueño *</label>
            <input type="text" name="dueno" class="form-control"
                   value="{{ $reparacione->dueno }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono *</label>
            <input type="text" name="telefono" class="form-control"
                   value="{{ $reparacione->telefono }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select">
                @foreach(['Esperando','Trabajando','Lista','Recogida'] as $estado)
                    <option value="{{ $estado }}" {{ $reparacione->estado == $estado ? 'selected' : '' }}>
                        {{ $estado }}
                    </option>
                @endforeach
            </select>
        </div>

        <a href="{{ route('reparaciones.index') }}" class="btn btn-secondary">
            Cancelar
        </a>
        <button type="submit" class="btn btn-primary">
            Actualizar
        </button>
    </form>

@endsection
