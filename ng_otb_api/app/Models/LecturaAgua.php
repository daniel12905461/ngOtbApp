<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LecturaAgua extends Model
{
    use HasFactory;

    protected $table = 'lecturas_agua';

    protected $fillable = [
        'medidor_id',
        'gestion_id',
        'periodo',
        'lectura_anterior',
        'lectura_actual',
        'consumo',
        'fecha_lectura',
        'lector_id',
        'estado',
        'observacion',
    ];

    protected $casts = [
        'lectura_anterior' => 'decimal:2',
        'lectura_actual' => 'decimal:2',
        'consumo' => 'decimal:2',
        'fecha_lectura' => 'date',
    ];

    public function medidor()
    {
        return $this->belongsTo(Medidor::class);
    }

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function lector()
    {
        return $this->belongsTo(User::class, 'lector_id');
    }

    public function cargoAgua()
    {
        return $this->hasOne(CargoAgua::class);
    }
}
