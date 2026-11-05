<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Egreso extends Model
{
    use HasFactory;

    protected $table = 'egresos';

    protected $fillable = [
        'gestion_id',
        'categoria_egreso_id',
        'beneficiario',
        'concepto',
        'fecha',
        'monto',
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
        'monto' => 'decimal:2',
    ];

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function categoriaEgreso()
    {
        return $this->belongsTo(CategoriaEgreso::class);
    }

    public function anuladaPor()
    {
        return $this->belongsTo(User::class, 'anulada_por');
    }
}
