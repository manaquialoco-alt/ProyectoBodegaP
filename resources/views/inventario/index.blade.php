@extends('layouts.app')
@section('titulo', 'Inventario')

@section('contenido')
<h3 class="mb-3">Inventario actual</h3>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-bg-primary"><div class="card-body">
            <div class="small">Productos registrados</div>
            <div class="fs-2 fw-bold">{{ $totalProductos }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-bg-danger"><div class="card-body">
            <div class="small">Con stock bajo</div>
            <div class="fs-2 fw-bold">{{ $totalStockBajo }}</div>
        </div></div>
    </div>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5">
        <input name="buscar" class="form-control" placeholder="Buscar por código o nombre..." value="{{ request('buscar') }}">
    </div>
    <div class="col-md-4">
        <select name="categoria" class="form-select">
            <option value="">Todas las categorías</option>
            @foreach($categorias as $cat)
                <option value="{{ $cat }}" @selected(request('categoria') == $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-secondary w-100">Buscar</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Código</th><th>Producto</th><th>Categoría</th><th class="text-end">Existencia</th><th class="text-end">Mínimo</th><th>Estado</th></tr>
            </thead>
            <tbody>
            @forelse($productos as $p)
                <tr class="{{ $p->stock_bajo ? 'table-danger' : '' }}">
                    <td>{{ $p->codigo }}</td>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->categoria }}</td>
                    <td class="text-end fw-bold">{{ $p->stock }} {{ $p->unidad_medida }}</td>
                    <td class="text-end">{{ $p->stock_minimo }}</td>
                    <td>
                        @if($p->stock_bajo)
                            <span class="badge bg-danger">Stock bajo</span>
                        @else
                            <span class="badge bg-success">Disponible</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-3">No se encontraron productos.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection