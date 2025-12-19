@extends('layouts.app')

@section('titulo', 'Nueva Reparación')

@section('contenido')

    <h1>Nueva Reparación</h1>

    {{-- Mensajes generales de error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reparaciones.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Tipo de bicicleta *</label>
            <input type="text" name="tipo_bicicleta" class="form-control" value="{{ old('tipo_bicicleta') }}" required>
            @error('tipo_bicicleta')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Marca *</label>
            <input type="text" name="marca" class="form-control" value="{{ old('marca') }}" required>
            @error('marca')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Reparación requerida *</label>
            <textarea name="reparacion" class="form-control" rows="3" required>{{ old('reparacion') }}</textarea>
            @error('reparacion')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre del dueño *</label>
            <input type="text" name="dueno" class="form-control" value="{{ old('dueno') }}" required>
            @error('dueno')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono *</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
            @error('telefono')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <a href="{{ route('reparaciones.index') }}" class="btn btn-secondary">
            Cancelar
        </a>
        <button type="submit" class="btn btn-primary">
            Guardar
        </button>
    </form>

@endsection
