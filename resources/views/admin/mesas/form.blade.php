@extends('layouts.app')

@php $editando = $mesa->exists; @endphp

@section('title', ($editando ? 'Editar mesa' : 'Nueva mesa').' · '.config('restaurante.nombre'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">{{ $editando ? "Editar mesa {$mesa->nombre}" : 'Nueva mesa' }}</h1>

                <form action="{{ $editando ? route('admin.mesas.update', $mesa) : route('admin.mesas.store') }}"
                      method="POST" novalidate>
                    @csrf
                    @if ($editando) @method('PUT') @endif

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $mesa->nombre) }}"
                               placeholder="Por ejemplo, T-5" maxlength="20"
                               class="form-control @error('nombre') is-invalid @enderror" required>
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="zona" class="form-label">Zona</label>
                            <select id="zona" name="zona" class="form-select @error('zona') is-invalid @enderror">
                                @foreach (config('restaurante.zonas') as $zona)
                                    <option value="{{ $zona }}" @selected(old('zona', $mesa->zona) === $zona)>{{ ucfirst($zona) }}</option>
                                @endforeach
                            </select>
                            @error('zona') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-6 mb-3">
                            <label for="capacidad" class="form-label">Capacidad</label>
                            <input type="number" id="capacidad" name="capacidad" min="1" max="20"
                                   value="{{ old('capacidad', $mesa->capacidad) }}"
                                   class="form-control @error('capacidad') is-invalid @enderror" required>
                            @error('capacidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-sm-flex">
                        <button type="submit" class="btn btn-warning flex-sm-grow-1">
                            {{ $editando ? 'Guardar cambios' : 'Crear mesa' }}
                        </button>
                        <a href="{{ route('admin.mesas.index') }}" class="btn btn-outline-secondary">Volver</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
