<?php

namespace App\Http\Requests\Commande;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
class CreateCommandeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
   public function rules(): array
    {
        return [
            // Table commandes
           
            'datecommande'   => 'required|date',
            'client_id'      => 'required|exists:clients,id',
            'note'           => 'nullable|string',

            // Table commandeproduits
            'produits' => 'required|array|min:1',

            'produits.*.produit_id' => 'required|exists:produits,id',
            'produits.*.stock_id' => 'required|exists:stocks,id',
            'produits.*.quantite_sortie' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            // Commande
           

            'datecommande.required' => 'La date de commande est obligatoire.',
            'datecommande.date'     => 'La date de commande est invalide.',

            'client_id.required' => 'Le client est obligatoire.',
            'client_id.exists'   => 'Le client sélectionné est invalide.',

            // Produits
            'produits.required' => 'Ajoutez au moins un produit à la commande.',
            'produits.array'    => 'Les produits doivent être sous forme de tableau.',
            'produits.min'      => 'Ajoutez au moins un produit.',

            'produits.*.produit_id.required' => 'Le produit est obligatoire.',
            'produits.*.produit_id.exists'   => 'Le produit sélectionné est invalide.',

            'produits.*.stock_id.required' => 'Le stock est obligatoire.',
            'produits.*.stock_id.exists'   => 'Le stock sélectionné est invalide.',

            'produits.*.quantite_sortie.required' => 'La quantité est obligatoire.',
            'produits.*.quantite_sortie.integer'  => 'La quantité doit être un entier.',
            'produits.*.quantite_sortie.min'      => 'La quantité doit être supérieure à 0.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        // Si la validation échoue, vous pouvez accéder aux erreurs
        $errors = $validator->errors()->toArray();

        // Retournez les erreurs dans la réponse JSON
        throw new HttpResponseException(response()->json(['errors' => $errors], JsonResponse::HTTP_UNPROCESSABLE_ENTITY));
    }
}
