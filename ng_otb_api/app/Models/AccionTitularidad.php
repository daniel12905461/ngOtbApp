<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccionTitularidad extends Model
{
    use HasFactory;

    protected $table = 'acciones_titularidades';

    protected $fillable = [
        'accion_id',
        'socio_id',
        'fecha_inicio',
        'fecha_fin',
        'motivo',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function accionAgua()
    {
        return $this->belongsTo(AccionAgua::class, 'accion_id');
    }

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }
}
