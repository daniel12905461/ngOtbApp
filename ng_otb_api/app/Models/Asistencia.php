<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'reunion_control_id',
        'persona_id',
        'estado',
    ];

    public function reunionControl()
    {
        return $this->belongsTo(ReunionControl::class);
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function multas()
    {
        return $this->hasMany(Multa::class);
    }
}
