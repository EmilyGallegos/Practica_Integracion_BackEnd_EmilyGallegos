<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//todo esto lo cambie

class ProductorControllerr extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //consultar todos los registro que existen en la tabla de productos
        return producto::query()
        ->with('categoria')
        ->orderBy('id','desc')
        ->paginate(10);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:productos,nombre',
            'stock' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
            'activa' => 'boolean',
            'categoria_id' => 'required|exists:categorias,id',
        ]);
        $producto = Producto::create($data);
        return response()->json($producto, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        //
        return $producto->load('categoria');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        //
        $data = $request->validate([
            'nombre'=>'sometimes|required|string|max:255|unique:productos,nombre,'.$producto->id,
            'stock'=>'sometimes|required|integer|min:0',
            'precio'=>'sometimes|required|numeric|min:0',
            'activa'=>'sometimes|required|boolean',
        ]);

        $producto->update($data);
        return response()->json($producto);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $producto->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
