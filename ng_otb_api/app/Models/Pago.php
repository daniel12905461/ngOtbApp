<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'socio_id',
        'gestion_id',
        'monto',
        'fecha',
        'metodo_pago',
        'numero_comprobante',
        'observacion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function multas()
    {
        return $this->belongsToMany(Multa::class, 'pago_multas')->withPivot('monto')->withTimestamps();
    }

    public function movimiento()
    {
        return $this->hasOne(Movimiento::class);
    }
}
