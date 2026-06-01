<?php

use Illuminate\Support\Facades\Route;

// Ruta de Inicio
Route::get('/', function () {
    return view('inicio');
});

// Ruta de Productos con su respectivo precio y stock.
Route::get('/productos', function () {
    $productos = [
        [
            'nombre' => 'Yerba mate',
            'precio' => 2500,
            'stock' => 15,
        ],
        [
            'nombre' => 'Te verde',
            'precio' => 1800,
            'stock' => 8,
        ],
        [
            'nombre' => 'Miel pura',
            'precio' => 3200,
            'stock' => 0,
        ],
        // NUEGO PRODUCTO AGREGADO
        [
            'nombre' => 'Alfajor de Maizcena',
            'precio' => 4000,
            'stock' => 24,
        ],
    ];

    return view('productos', [
        'productos' => $productos,
    ]);
});

// Ruta de Contacto
Route::get('/contacto', function () {
    $email = 'contacto@gmail.com';

    return view('contacto', [
        'email' => $email,
    ]);
});

// Ruta de Nosotros
Route::get('/nosotros', function () {
    return view('nosotros');
});