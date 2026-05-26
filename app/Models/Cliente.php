<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;

    // Campos de la tabla 'clientes' que se pueden llenar desde los formularios
    protected $fillable = ['nombre', 'telefono'];

    /**
     * Relación: Un cliente puede tener muchos pedidos en la pastelería.
     */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}