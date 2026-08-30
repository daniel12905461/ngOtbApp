<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Multa extends Model
{
    use HasFactory;

    protected $table = 'multas';

    protected $fillable = [
        'socio_id',
        'asistencia_id',
        'gestion_id',
        'tipo',
        'monto',
        'fecha',
        'estado',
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

    public function asistencia()
    {
        return $this->belongsTo(Asistencia::class);
    }

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function pagos()
    {
        return $this->belongsToMany(Pago::class, 'pago_multas')->withPivot('monto')->withTimestamps();
    }
}
