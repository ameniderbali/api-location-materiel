<?php

namespace App\Http\Requests;

use App\Models\Materiel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMaterielRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Materiel $materiel */
        $materiel = $this->route('materiel');

        return $this->user()->can('update', $materiel);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'famille_id' => ['required', 'exists:familles,id'],
            'nom' => ['required', 'string'],
            'description' => ['required', 'string'],
            'prix_par_jour' => ['required', 'integer', 'min:1'],
            'quantite' => ['required', 'integer', 'min:1'],
            'date_achat' => ['required', 'date'],
            'disponible' => ['boolean'],
            'activites' => ['array'],
            'activites.*' => ['exists:activites,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'famille_id.required' => 'La famille est obligatoire.',
            'famille_id.exists' => 'La famille sélectionnée est invalide.',
            'nom.required' => 'Le nom est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'prix_par_jour.required' => 'Le prix par jour est obligatoire.',
            'prix_par_jour.integer' => 'Le prix par jour doit être un entier.',
            'prix_par_jour.min' => 'Le prix par jour doit être au moins :min.',
            'quantite.required' => 'La quantité est obligatoire.',
            'quantite.integer' => 'La quantité doit être un entier.',
            'quantite.min' => 'La quantité doit être au moins :min.',
            'date_achat.required' => "La date d'achat est obligatoire.",
            'date_achat.date' => "La date d'achat doit être une date valide.",
            'disponible.boolean' => 'Le champ disponible doit être vrai ou faux.',
            'activites.array' => 'Les activités doivent être un tableau.',
            'activites.*.exists' => "L'une des activités sélectionnées est invalide.",
        ];
    }
}
