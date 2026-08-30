<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    use HasFactory;

    protected $table = 'movimientos';

    protected $fillable = [
        'gestion_id',
        'categoria_movimiento_id',
        'socio_id',
        'pago_id',
        'concepto',
        'monto',
        'fecha',
        'observacion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
    ];

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaMovimiento::class, 'categoria_movimiento_id');
    }

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function pago()
    {
        return $this->belongsTo(Pago::class);
    }
}
