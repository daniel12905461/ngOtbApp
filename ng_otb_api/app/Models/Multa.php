<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Multa extends Model
{
    use HasFactory;

    protected $fillable = [
        'persona_id',
        'reunion_id',
        'asistencia_id',
        'monto',
        'motivo'
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function reunion()
    {
        return $this->belongsTo(Reunion::class);
    }

    public function asistencia()
    {
        return $this->belongsTo(Asistencia::class);
    }
}
