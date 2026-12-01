<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'unique' => 'El :attribute ya está registrado.',
    'numeric' => 'El campo :attribute debe ser un número.',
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
    ],
];