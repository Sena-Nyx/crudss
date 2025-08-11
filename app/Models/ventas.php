<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ventas extends Model
{
    protected $primaryKey = 'id_venta';
    protected $fillable = [
        'id_empleado',
        'id_producto',
        'fecha',
        'cantidad',
        'subtotal',
        'total'
    ];

    // Relación con Empleado
    public function empleado()
    {
        return $this->belongsTo(\App\Models\empleado::class, 'id_empleado', 'id');
    }

    // Relación con Producto
    public function producto()
    {
        return $this->belongsTo(\App\Models\producto::class, 'id_producto', 'id');
    }
}
