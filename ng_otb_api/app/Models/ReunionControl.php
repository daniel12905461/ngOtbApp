<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReunionControl extends Model
{
    use HasFactory;

    protected $table = 'reunion_controles';

    protected $fillable = [
        'reunion_id',
        'numero_control',
        'fecha_hora',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
    ];

    public function reunion()
    {
        return $this->belongsTo(Reunion::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'reunion_control_id');
    }
}
