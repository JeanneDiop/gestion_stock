<?php

namespace App\Http\Requests\Stock;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;


class CreateStockRequest extends FormRequest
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
        'quantite_entree' => 'required|integer|min:0',
        'quantite_stock' => 'required|integer|min:0',
        'prix_achat' => 'required|integer|min:0',
        'prix_vente' => 'required|integer|min:0',
        'seuil_alerte' => 'required|integer|min:0',
        'produit_id' => 'required|exists:produits,id'
        ];
    }
    public function messages(): array
{
    return [
        'quantite_entree.required' => 'La quantité entrée est obligatoire.',
        'quantite_entree.integer' => 'La quantité entrée doit être un nombre.',
        'quantite_entree.min' => 'La quantité entrée ne peut pas être négative.',

        'quantite_stock.required' => 'La quantité du stock est obligatoire.',
        'quantite_stock.integer' => 'La quantité du stock doit être un nombre.',
        'quantite_stock.min' => 'La quantité du stock ne peut pas être négative.',

        'prix_achat.required' => 'Le prix d\'achat est obligatoire.',
        'prix_achat.integer' => 'Le prix d\'achat doit être un nombre.',
        'prix_achat.min' => 'Le prix d\'achat ne peut pas être négatif.',

        'prix_vente.required' => 'Le prix de vente est obligatoire.',
        'prix_vente.integer' => 'Le prix de vente doit être un nombre.',
        'prix_vente.min' => 'Le prix de vente ne peut pas être négatif.',

        'seuil_alerte.required' => 'Le seuil d\'alerte est obligatoire.',
        'seuil_alerte.integer' => 'Le seuil d\'alerte doit être un nombre.',
        'seuil_alerte.min' => 'Le seuil d\'alerte ne peut pas être négatif.',

        'produit_id.required' => 'Le produit est obligatoire.',
        'produit_id.exists' => 'Le produit sélectionné n\'existe pas.'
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
