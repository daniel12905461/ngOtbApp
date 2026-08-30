<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reunion extends Model
{
    use HasFactory;

    protected $table = 'reuniones';

    protected $fillable = [
        'gestion_id',
        'reunion_configuracion_id',
        'titulo',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'lugar',
        'estado',
        'observacion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'hora_inicio' => 'string',
        'hora_fin' => 'string',
    ];

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function configuracion()
    {
        return $this->belongsTo(ReunionConfiguracion::class, 'reunion_configuracion_id');
    }

    public function controles()
    {
        return $this->hasMany(ReunionControl::class);
    }
}
