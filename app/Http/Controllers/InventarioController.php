<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $productos = Producto::query()
            ->when($request->buscar, function ($consulta, $texto) {
                $consulta->where(function ($q) use ($texto) {
                    $q->where('nombre', 'like', "%{$texto}%")
                      ->orWhere('codigo', 'like', "%{$texto}%");
                });
            })
            ->when($request->categoria, fn ($consulta, $cat) => $consulta->where('categoria', $cat))
            ->orderBy('nombre')
            ->get();

        $categorias = Producto::select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');

        $totalProductos = Producto::count();
        $totalStockBajo = Producto::whereColumn('stock', '<=', 'stock_minimo')->count();

        return view('inventario.index', compact('productos', 'categorias', 'totalProductos', 'totalStockBajo'));
    }
}