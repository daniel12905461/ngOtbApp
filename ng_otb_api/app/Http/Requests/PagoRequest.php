<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PagoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'socio_id' => ['required','exists:socios,id'],
            'gestion_id' => ['required','exists:gestiones,id'],
            'monto' => ['required','numeric','min:0'],
            'fecha' => ['required','date'],
            'metodo_pago' => ['required','string'],
            'numero_comprobante' => ['nullable','string'],
            'observacion' => ['nullable','string'],
            'multas' => ['nullable','array'],
        ];
    }
}
