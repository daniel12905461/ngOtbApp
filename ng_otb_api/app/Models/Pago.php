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
        'fecha',
        'monto_total',
        'metodo_pago',
        'numero_comprobante',
        'estado',
        'observacion',
        'motivo_anulacion',
        'fecha_anulacion',
        'anulado_por',
    ];

    protected $casts = [
        'fecha' => 'date',
        'fecha_anulacion' => 'date',
        'monto_total' => 'decimal:2',
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function detalles()
    {
        return $this->hasMany(PagoDetalle::class);
    }

    public function ingreso()
    {
        return $this->hasOne(Ingreso::class);
    }

    public function anuladaPor()
    {
        return $this->belongsTo(User::class, 'anulado_por');
    }
}
