<?php

namespace App\Http\Requests\Produit;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateProduitRequest extends FormRequest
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
        'nomproduit' => 'required|string|max:255',
        'description' => 'required|string|max:255',
        'image' => 'nullable|string',
        'etat' => 'nullable|in:Disponible,Rupture',
        'categorie_id' => 'required|exists:categories,id',
        'fournisseur_id' => 'required|exists:fournisseurs,id'
    ];
}
public function messages(): array
{
    return [
        'nomproduit.required' => 'Le nom du produit est obligatoire.',
        'nomproduit.string' => 'Le nom du produit doit être une chaîne de caractères.',
        'nomproduit.max' => 'Le nom du produit ne doit pas dépasser 255 caractères.',

        'description.required' => 'La description est obligatoire.',
        'description.string' => 'La description doit être une chaîne de caractères.',
        'description.max' => 'La description ne doit pas dépasser 255 caractères.',

        'image.string' => 'L\'image doit être une chaîne de caractères.',


        'etat.in' => 'L\'état doit être Disponible ou Rupture.',

        'categorie_id.required' => 'La catégorie est obligatoire.',
        'categorie_id.exists' => 'La catégorie sélectionnée n\'existe pas.',

        'fournisseur_id.required' => 'Le fournisseur est obligatoire.',
        'fournisseur_id.exists' => 'Le fournisseur sélectionné n\'existe pas.'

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
