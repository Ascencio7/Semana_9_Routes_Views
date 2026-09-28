<?php

namespace App\Http\Controllers;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = [
            ['codigo' => 1, 'nombre' => 'Camisa Sport', 'precio' => 25],
            ['codigo' => 2, 'nombre' => 'Jean Azul', 'precio' => 35],
            ['codigo' => 3, 'nombre' => 'Zapatos Deportivos', 'precio' => 75],
        ];

        return view('productos', compact('productos'));
    }
}
