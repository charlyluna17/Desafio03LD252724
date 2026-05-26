<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    // Campos habilitados para el CRUD de tus pasteles y postres
    protected $fillable = ['nombre', 'descripcion', 'precio'];

    /**
     * Relación: Un producto puede estar en muchos pedidos.
     */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}
