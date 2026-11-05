<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'persona_id',
        'email',
        'password',
        'estado',
        'ultimo_acceso',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'ultimo_acceso' => 'datetime',
        'password' => 'hashed',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'rol_user');
    }

    public function lecturasAgua()
    {
        return $this->hasMany(LecturaAgua::class, 'lector_id');
    }
}
