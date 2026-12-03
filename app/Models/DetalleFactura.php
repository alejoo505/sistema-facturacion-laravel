<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleFactura extends Model
{
    protected $table = 'detalle_factura';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['cod_factura', 'cod_articulo', 'cantidad', 'total'];

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'cod_articulo', 'id_articulo');
    }
}