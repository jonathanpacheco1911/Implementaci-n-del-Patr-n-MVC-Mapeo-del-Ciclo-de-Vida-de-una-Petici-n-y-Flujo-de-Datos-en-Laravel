@extends('layouts.app')

@section('titulo', 'Lugares turísticos')

@section('contenido')
    <h1 class="mb-4">Destinos turísticos</h1>

    <div class="row g-4">
        @foreach ($lugares as $lugar)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $lugar['categoria'] }}</span>
                        <h5 class="card-title">{{ $lugar['titulo'] }}</h5>
                        <p class="text-muted mb-1">{{ $lugar['departamento'] }}</p>
                        <p class="card-text small">{{ Str::limit($lugar['descripcion'], 100) }}</p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="{{ route('lugares.show', $lugar['id']) }}" class="btn btn-outline-primary btn-sm w-100">
                            Ver detalle
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection