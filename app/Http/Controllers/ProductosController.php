<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductosController extends Controller
{
    public function index()
    {
        $productos = Producto::orderBy('nombre')->get();

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.form', ['producto' => new Producto()]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo' => 'required|string|max:30|unique:productos,codigo',
            'nombre' => 'required|string|max:150',
            'categoria' => 'required|string|max:100',
            'unidad_medida' => 'required|string|max:30',
            'stock' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
        ]);
        Producto::create($datos);

        return redirect()->route('productos.index')->with('exito', 'Producto registrado correctamente.');
    }

    public function edit(Producto $producto)
    {
        return view('productos.form', compact('producto'));
    }

    // La existencia (stock) no se edita aquí: cambiará con entradas y salidas
    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:30', Rule::unique('productos', 'codigo')->ignore($producto->id)],
            'nombre' => 'required|string|max:150',
            'categoria' => 'required|string|max:100',
            'unidad_medida' => 'required|string|max:30',
            'stock_minimo' => 'required|numeric|min:0',
        ]);
        $producto->update($datos);

        return redirect()->route('productos.index')->with('exito', 'Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->movimientos()->exists()) {
            return back()->with('error', 'No se puede eliminar: el producto ya tiene movimientos.');
        }
        $producto->delete();

        return back()->with('exito', 'Producto eliminado.');
    }
}