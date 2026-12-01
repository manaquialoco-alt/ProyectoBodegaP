@extends('layouts.app')
@section('titulo', $producto->exists ? 'Editar producto' : 'Nuevo producto')

@section('contenido')
<h3 class="mb-3">{{ $producto->exists ? 'Editar producto' : 'Nuevo producto' }}</h3>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ $producto->exists ? route('productos.update', $producto) : route('productos.store') }}">
            @csrf
            @if($producto->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Código *</label>
                    <input name="codigo" class="form-control" value="{{ old('codigo', $producto->codigo) }}" placeholder="Ej. CEM-001" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Nombre *</label>
                    <input name="nombre" class="form-control" value="{{ old('nombre', $producto->nombre) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Categoría *</label>
                    <input name="categoria" class="form-control" list="categorias" value="{{ old('categoria', $producto->categoria) }}" required>
                    <datalist id="categorias">
                        <option value="Cemento y agregados"><option value="Acero"><option value="Eléctrico">
                        <option value="Plomería"><option value="Acabados"><option value="Madera">
                    </datalist>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Unidad de medida *</label>
                    <input name="unidad_medida" class="form-control" list="unidades" value="{{ old('unidad_medida', $producto->unidad_medida) }}" required>
                    <datalist id="unidades">
                        <option value="bolsa"><option value="unidad"><option value="varilla"><option value="m³">
                        <option value="galón"><option value="libra"><option value="rollo"><option value="lámina">
                    </datalist>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Existencia inicial *</label>
                    @if($producto->exists)
                        <input class="form-control" value="{{ $producto->stock }}" disabled>
                        <small class="text-muted">La existencia cambiará con entradas y salidas.</small>
                    @else
                        <input type="number" step="0.01" min="0" name="stock" class="form-control" value="{{ old('stock', 0) }}" required>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stock mínimo *</label>
                    <input type="number" step="0.01" min="0" name="stock_minimo" class="form-control" value="{{ old('stock_minimo', $producto->stock_minimo ?? 0) }}" required>
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-primary">Guardar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection