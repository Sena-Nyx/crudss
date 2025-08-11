<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class membresia extends Model
{
    protected $primaryKey = 'id_membresia';

    protected $fillable = [
        'id_user',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'dias_restantes'
    ];
}