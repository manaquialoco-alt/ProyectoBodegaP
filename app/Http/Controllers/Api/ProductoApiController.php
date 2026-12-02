<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoApiController extends Controller
{
    // GET /api/productos  → lista todos los productos (se puede buscar con ?buscar=)
    public function index(Request $request)
    {
        $productos = Producto::query()
            ->when($request->buscar, fn ($q, $texto) => $q->where('nombre', 'like', "%{$texto}%"))
            ->orderBy('nombre')
            ->get();

        return response()->json($productos);
    }

    // GET /api/productos/stock-bajo  → productos con existencia igual o menor al mínimo
    public function stockBajo()
    {
        $productos = Producto::whereColumn('stock', '<=', 'stock_minimo')->orderBy('nombre')->get();

        return response()->json($productos);
    }

    // GET /api/productos/{id}  → un solo producto
    public function show(Producto $producto)
    {
        return response()->json($producto);
    }

    // POST /api/productos  → crea un producto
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

        $producto = Producto::create($datos);

        return response()->json([
            'mensaje' => 'Producto creado correctamente',
            'producto' => $producto,
        ], 201);
    }

    // PUT /api/productos/{id}  → actualiza un producto
    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'codigo' => ['sometimes', 'string', 'max:30', Rule::unique('productos', 'codigo')->ignore($producto->id)],
            'nombre' => 'sometimes|string|max:150',
            'categoria' => 'sometimes|string|max:100',
            'unidad_medida' => 'sometimes|string|max:30',
            'stock' => 'sometimes|numeric|min:0',
            'stock_minimo' => 'sometimes|numeric|min:0',
        ]);

        $producto->update($datos);

        return response()->json([
            'mensaje' => 'Producto actualizado correctamente',
            'producto' => $producto,
        ]);
    }

    // DELETE /api/productos/{id}  → elimina un producto
    public function destroy(Producto $producto)
    {
        if ($producto->movimientos()->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar: el producto ya tiene movimientos.',
            ], 409);
        }

        $producto->delete();

        return response()->json(['mensaje' => 'Producto eliminado correctamente']);
    }
}