@extends('layouts.app')
@section('titulo', 'Productos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Productos</h3>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo producto</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Código</th><th>Nombre</th><th>Categoría</th><th>Unidad</th><th class="text-end">Existencia</th><th class="text-end">Mínimo</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse($productos as $p)
                <tr>
                    <td>{{ $p->codigo }}</td>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->categoria }}</td>
                    <td>{{ $p->unidad_medida }}</td>
                    <td class="text-end">{{ $p->stock }}</td>
                    <td class="text-end">{{ $p->stock_minimo }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('productos.edit', $p) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form method="POST" action="{{ route('productos.destroy', $p) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este producto?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-3">No hay productos registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection