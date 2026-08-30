<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $personaId = $this->route('persona')?->id ?? null;

        return [
            'ci' => ['required','string','max:255','unique:personas,ci' . ($personaId ? ",{$personaId}" : '')],
            'nombres' => ['required','string','max:255'],
            'apellido_paterno' => ['required','string','max:255'],
            'apellido_materno' => ['nullable','string','max:255'],
            'telefono' => ['nullable','string','max:50'],
            'direccion' => ['nullable','string','max:500'],
            'estado' => ['sometimes','boolean'],
        ];
    }
}
