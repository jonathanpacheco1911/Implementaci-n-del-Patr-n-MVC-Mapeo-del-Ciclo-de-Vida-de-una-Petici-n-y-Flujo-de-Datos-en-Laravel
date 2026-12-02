@extends('layouts.app')

@section('titulo', $lugar['titulo'])

@section('contenido')
    <a href="{{ route('lugares.index') }}" class="btn btn-link ps-0 mb-3">← Volver al catálogo</a>

    @if (session('exito'))
        <div class="alert alert-success">{{ session('exito') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <span class="badge bg-primary mb-2">{{ $lugar['categoria'] }}</span>
            <h1 class="h2">{{ $lugar['titulo'] }}</h1>
            <p class="text-muted">📍 {{ $lugar['departamento'] }}</p>
            <p>{{ $lugar['descripcion'] }}</p>

            <h5 class="mt-4">Precios (USD)</h5>
            <ul class="list-group mb-4">
                @foreach ($lugar['precios'] as $concepto => $precio)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ ucfirst(str_replace('_', ' ', $concepto)) }}</span>
                        <strong>${{ number_format($precio, 2) }}</strong>
                    </li>
                @endforeach
            </ul>

            <p><strong>Horario:</strong> {{ $lugar['horario'] }}</p>
            <p><strong>Cómo llegar:</strong> {{ $lugar['como_llegar'] }}</p>

            <h5 class="mt-4">Actividades</h5>
            <ul>
                @foreach ($lugar['actividades'] as $actividad)
                    <li>{{ $actividad }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5>Solicitar más información</h5>
            <form method="POST" action="{{ route('lugares.contacto', $lugar['id']) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}">
                    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Mensaje</label>
                    <textarea name="mensaje" rows="3" class="form-control @error('mensaje') is-invalid @enderror">{{ old('mensaje') }}</textarea>
                    @error('mensaje') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Enviar</button>
            </form>
        </div>
    </div>
@endsection