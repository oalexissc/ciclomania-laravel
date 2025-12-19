@extends('layouts.app')

@section('titulo', 'Reparaciones')

@section('contenido')

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Reparaciones</h1>
        <a href="{{ route('reparaciones.create') }}" class="btn btn-primary">
            Nueva reparación
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Dueño</th>
                <th>Bicicleta</th>
                <th>Reparación</th>
                <th>Estado</th>
                <th>Ingreso</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse($reparaciones as $r)
                <tr>
                    <td>
                        <strong>{{ $r->dueno }}</strong><br>
                        <small>{{ $r->telefono }}</small>
                    </td>
                    <td>
                        {{ $r->tipo_bicicleta }}<br>
                        <small>{{ $r->marca }}</small>
                    </td>
                    <td>{{ $r->reparacion }}</td>
                    <td>
                        @php
                            $color = match($r->estado) {
                                'Esperando' => 'secondary',
                                'Trabajando' => 'warning',
                                'Lista' => 'success',
                                'Recogida' => 'dark',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $color }}">
                                {{ $r->estado }}
                            </span>
                    </td>
                    <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('reparaciones.edit', $r) }}" class="btn btn-sm btn-warning">
                            Editar
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No hay reparaciones registradas
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

@endsection
