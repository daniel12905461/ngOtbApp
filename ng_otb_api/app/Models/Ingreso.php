<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingreso extends Model
{
    use HasFactory;

    protected $table = 'ingresos';

    protected $fillable = [
        'gestion_id',
        'categoria_ingreso_id',
        'socio_id',
        'pago_id',
        'origen',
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

    public function categoriaIngreso()
    {
        return $this->belongsTo(CategoriaIngreso::class);
    }

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function pago()
    {
        return $this->belongsTo(Pago::class);
    }

    public function anuladaPor()
    {
        return $this->belongsTo(User::class, 'anulada_por');
    }
}
