<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'unique' => 'El :attribute ya está registrado.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'exists' => 'El :attribute seleccionado no existe.',
    'in' => 'El :attribute debe ser: :values.',
    'date' => 'El campo :attribute no es una fecha válida.',
    'before_or_equal' => 'La :attribute no puede ser una fecha futura.',
    'gt' => ['numeric' => 'El campo :attribute debe ser mayor que :value.'],
    'min' => ['numeric' => 'El campo :attribute debe ser al menos :min.'],
    'max' => ['string' => 'El campo :attribute no debe tener más de :max caracteres.'],

    'attributes' => [
        'email' => 'correo',
        'password' => 'contraseña',
        'codigo' => 'código',
        'nombre' => 'nombre',
        'categoria' => 'categoría',
        'unidad_medida' => 'unidad de medida',
        'stock' => 'existencia inicial',
        'stock_minimo' => 'stock mínimo',
        'producto_id' => 'producto',
        'tipo' => 'tipo',
        'cantidad' => 'cantidad',
        'fecha' => 'fecha',
        'detalle' => 'detalle',
        'user_id' => 'usuario',
    ],
];