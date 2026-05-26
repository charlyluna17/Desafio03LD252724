<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Muestra la lista de todos los productos (Vista Principal del CRUD).
     */
    public function index()
    {
        // 1. Jalamos todos los productos de la base de datos
        $productos = Producto::all();
        
        // 2. Mandamos los datos a la vista index.blade.php dentro de la carpeta productos
        return view('productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create()
    {
        return view('productos.create');
    }

    /**
     * Guarda el producto recién creado en la base de datos (Validación de la UDB).
     */
    public function store(Request $request)
    {
        // Validamos que los datos cumplan con las restricciones obligatorias
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
        ]);

        // Guardamos de forma masiva en la base de datos usando Eloquent
        Producto::create($request->all());

        return redirect()->route('productos.index')->with('success', '¡Postre agregado con éxito!');
    }

    /**
     * Muestra un producto específico (Requerido por la estructura Resource).
     */
    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    /**
     * Muestra el formulario para editar los datos de un producto existente.
     */
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    /**
     * Actualiza el producto en la base de datos tras la edición.
     */
    public function update(Request $request, Producto $producto)
    {
        // Validación de datos antes de guardar cambios
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
        ]);

        // Actualizamos los cambios usando Eloquent masivo
        $producto->update($request->all());

        return redirect()->route('productos.index')->with('success', '¡Postre actualizado con éxito!');
    }

    /**
     * Elimina un producto de la base de datos.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')->with('success', '¡Postre eliminado correctamente!');
    }
}