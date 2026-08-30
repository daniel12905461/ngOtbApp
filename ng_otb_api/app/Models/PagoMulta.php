<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoMulta extends Model
{
    use HasFactory;

    protected $table = 'pago_multas';

    protected $fillable = [
        'pago_id',
        'multa_id',
        'monto',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
    ];

    public function pago()
    {
        return $this->belongsTo(Pago::class);
    }

    public function multa()
    {
        return $this->belongsTo(Multa::class);
    }
}
