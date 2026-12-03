<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devolucion extends Model
{
    protected $table = 'devolucion';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'cod_detallefactura', 'cod_detallearticulo',
        'Motivo', 'Fecha_devolucion', 'cantidad'
    ];

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'cod_detallearticulo', 'id_articulo');
    }
}