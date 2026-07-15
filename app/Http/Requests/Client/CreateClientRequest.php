<?php

namespace App\Http\Requests\Client;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateClientRequest extends FormRequest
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
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'telephone' => ['required', 'regex:/^(77|78|76|70|33)\d{7}$/'],
        'adresse' => 'required|string|max:255',
        'ville' => 'nullable|string|max:255',
        'pays' => 'nullable|string|max:255',
    ];
}

public function messages(): array
{
    return [
        'nom.required' => 'Le champ nom est obligatoire.',
        'nom.string' => 'Le nom doit être une chaîne de caractères.',
        'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',

        'prenom.required' => 'Le champ prénom est obligatoire.',
        'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
        'prenom.max' => 'Le prénom ne doit pas dépasser 255 caractères.',

        'telephone.required' => 'Le champ téléphone est obligatoire.',
      'telephone.regex' => 'Le numéro de téléphone doit commencer par 77, 78, 76 ,70 ou 33 et contenir 9 chiffres.',

        'adresse.required' => 'Le champ adresse est obligatoire.',
        'adresse.string' => 'L\'adresse doit être une chaîne de caractères.',
        'adresse.max' => 'L\'adresse ne doit pas dépasser 255 caractères.',

        'ville.string' => 'La ville doit être une chaîne de caractères.',
        'ville.max' => 'La ville ne doit pas dépasser 255 caractères.',

        'pays.string' => 'Le pays doit être une chaîne de caractères.',
        'pays.max' => 'Le pays ne doit pas dépasser 255 caractères.',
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
