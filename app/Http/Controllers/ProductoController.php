<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Listar productos
    public function index()
    {
        return response()->json([
            'mensaje' => 'Listado de productos',
            'data' => [] // aquí iría la consulta a la BD
        ]);
    }

    // Crear producto
    public function store(Request $request)
    {
        return response()->json([
            'mensaje' => 'Producto creado',
            'data' => $request->all()
        ], 201);
    }

    // Mostrar producto específico
    public function show(string $id)
    {
        return response()->json([
            'mensaje' => "Mostrando producto con id $id"
        ]);
    }

    // Actualizar producto
    public function update(Request $request, string $id)
    {
        return response()->json([
            'mensaje' => "Producto $id actualizado",
            'data' => $request->all()
        ]);
    }

    // Eliminar producto
    public function destroy(string $id)
    {
        return response()->json([
            'mensaje' => "Producto $id eliminado"
        ]);
    }
}
