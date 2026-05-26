<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pedido extends Model
{
    use HasFactory;

    // Campos que se llenan al registrar una venta
    protected $fillable = ['cliente_id', 'producto_id', 'cantidad', 'total'];

    /**
     * Relación: El pedido le pertenece a un Cliente específico.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Relación: El pedido le pertenece a un Producto específico.
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}