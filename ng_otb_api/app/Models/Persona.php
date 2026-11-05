<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = [
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'ci',
        'fecha_nacimiento',
        'sexo',
        'fotografia',
        'celular',
        'correo',
        'direccion',
        'barrio_zona',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    public function socio()
    {
        return $this->hasOne(Socio::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function asignacionesCargo()
    {
        return $this->hasMany(AsignacionCargo::class);
    }
}
