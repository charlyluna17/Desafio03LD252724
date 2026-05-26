<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\Producto;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    /**
     * Muestra el listado de todos los pedidos realizados.
     */
    public function index()
    {
        // Usamos eager loading (with) para cargar las relaciones de golpe y no saturar MySQL
        $pedidos = Pedido::with(['cliente', 'producto'])->get();
        return view('pedidos.index', compact('pedidos'));
    }

    /**
     * Muestra el formulario para registrar un nuevo pedido.
     */
    public function create()
    {
        // Necesitamos enviar todos los clientes y productos para los select del formulario
        $clientes = Cliente::all();
        $productos = Producto::all();
        return view('pedidos.create', compact('clientes', 'productos'));
    }

    /**
     * Almacena el pedido recién creado en la base de datos.
     */
    public function store(Request $request)
    {
        // Validación estricta de los campos relacionales y numéricos
        $request->validate([
            'cliente_id'  => 'required|exists:clientes,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad'    => 'required|integer|min:1',
            'total'       => 'required|numeric|min:0',
        ]);

        // Guardado masivo usando la propiedad $fillable del modelo Pedido
        Pedido::create($request->all());

        return redirect()->route('pedidos.index')->with('success', '¡Pedido registrado con éxito!');
    }

    /**
     * Muestra el detalle de un pedido específico (Opcional para la estructura resource).
     */
    public function show(Pedido $pedido)
    {
        return view('pedidos.show', compact('pedido'));
    }

    /**
     * Muestra el formulario para editar un pedido (Opcional).
     */
    public function edit(Pedido $pedido)
    {
        $clientes = Cliente::all();
        $productos = Producto::all();
        return view('pedidos.edit', compact('pedido', 'clientes', 'productos'));
    }

    /**
     * Actualiza un pedido en la base de datos (Opcional).
     */
    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'cliente_id'  => 'required|exists:clientes,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad'    => 'required|integer|min:1',
            'total'       => 'required|numeric|min:0',
        ]);

        $pedido->update($request->all());

        return redirect()->route('pedidos.index')->with('success', '¡Pedido actualizado con éxito!');
    }

    /**
     * Elimina (cancela) un pedido de la base de datos.
     */
    public function destroy(Pedido $pedido)
    {
        $pedido->delete();
        return redirect()->route('pedidos.index')->with('success', 'Pedido eliminado correctamente.');
    }
}