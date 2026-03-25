<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCentreRequest extends FormRequest
{
    /**
     * Defineix si l'usuari pot actualitzar.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regles de validació per l'actualització. Ignorent l'ID propi del centre.
     */
    public function rules(): array
    {
        $centreId = $this->route('centre')->id; // Agafem el centre de l'URL actual
        
        return [
            // Pot mantenir el nom, però no posar-ne un que ja tingui algun altre.
            'nom' => 'required|string|max:150|unique:centres,nom,' . $centreId,
            'adreca' => 'nullable|string|max:255',
            'telefon' => 'nullable|string|max:20',
            'correu' => 'nullable|email|max:100',
            'actiu' => 'boolean' // A vegades el marquen d'inactiu o el reactiven des del formulari directament
        ];
    }
}
