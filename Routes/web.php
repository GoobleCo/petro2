<?php

use Illuminate\Support\Facades\Route;

// 1. Ruta Raíz
Route::get('/', function () {
    $alumno = "Tu Nombre Aquí"; // Cambia esto por tu nombre
    $esAdmin = true; // Puedes probar cambiándolo a false
    
    return view('inicio', compact('alumno', 'esAdmin'));
})->name('inicio');

// 2. Ruta Catálogo
Route::get('/catalogo', function () {
    $insumos = [
        ['nombre' => 'Arduino Uno', 'precio' => 15000],
        ['nombre' => 'Tester Digital', 'precio' => 8500],
        ['nombre' => 'Protoboard 830 puntos', 'precio' => 4200]
    ];

    return view('catalogo', compact('insumos'));
})->name('catalogo');

// 3. Ruta Insumo con ID
Route::get('/insumo/{id}', function ($id) {
    return view('detalle', compact('id'));
})->name('insumo.detalle');