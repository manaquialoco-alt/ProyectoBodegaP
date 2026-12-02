<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    
    public function index(Request $request)
    {
        $movimientos = Movimiento::with('producto:id,codigo,nombre,unidad_medida')
            ->when($request->tipo, fn ($q, $tipo) => $q->where('tipo', $tipo))
            ->when($request->producto_id, fn ($q, $id) => $q->where('producto_id', $id))
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();

        return response()->json($movimientos);
    }


    public function show(Movimiento $movimiento)
    {
        return response()->json($movimiento->load('producto:id,codigo,nombre,unidad_medida'));
    }

    
    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo' => 'required|in:entrada,salida',
            'cantidad' => 'required|numeric|gt:0',
            'fecha' => 'required|date|before_or_equal:today',
            'detalle' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

      
        return DB::transaction(function () use ($datos) {
            $producto = Producto::lockForUpdate()->find($datos['producto_id']);

      
            if ($datos['tipo'] === 'salida' && $datos['cantidad'] > $producto->stock) {
                return response()->json([
                    'mensaje' => "No hay suficiente existencia de {$producto->nombre}. Disponible: {$producto->stock} {$producto->unidad_medida}.",
                ], 422);
            }

            $movimiento = Movimiento::create($datos);

            if ($datos['tipo'] === 'entrada') {
                $producto->increment('stock', $datos['cantidad']);
            } else {
                $producto->decrement('stock', $datos['cantidad']);
            }

            return response()->json([
                'mensaje' => $datos['tipo'] === 'entrada' ? 'Entrada registrada correctamente' : 'Salida registrada correctamente',
                'movimiento' => $movimiento,
                'stock_actual' => $producto->fresh()->stock,
            ], 201);
        });
    }
}