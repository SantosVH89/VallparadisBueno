<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCentreRequest extends FormRequest
{
    /**
     * Defineix si l'usuari pot o no fer això (Ho veurem amb Rols al Middleware).
     */
    public function authorize(): bool
    {
        return true; // Deixem obert, ho protegim a nivell controlador/ruta
    }

    /**
     * Regles de validació exigides per crear un nou centre.
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:150|unique:centres,nom',
            'adreca' => 'nullable|string|max:255',
            'telefon' => 'nullable|string|max:20',
            'correu' => 'nullable|email|max:100',
        ];
    }
}
