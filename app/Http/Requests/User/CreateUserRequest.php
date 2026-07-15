<?php

namespace App\Http\Requests\User;

use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


 public function rules(): array
    { 
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => ['required','string','email','max:255','regex:/^[A-Za-z]+[A-Za-z0-9._%+-]+@+[A-Za-z][A-Za-z0-9.-]+.[A-Za-z]{2,}$/'],
            'password' => 'required|min:8',
            'telephone' => ['required', 'regex:/^(77|78|76|70|75|33)\d{7}$/'],
            'genre' => ['required', 'string', Rule::in(['Homme', 'Femme'])],
            'adresse' => 'required|string',
            'etat' => ['sometimes', 'string', Rule::in(['actif', 'inactif'])],
            'role_nom' => 'required|in:admin,vendeur,superviseur',
        ];
    }
        public function messages()
    {
        return [
            'nom.required' => 'Le champ nom est requis.',
            'prenom.required' => 'Le champ prénom est requis.',
            'email.required' => 'Le champ email est requis.',
            'email.email' => 'Le champ email doit être une adresse email valide.',
            'password.min' => 'Le champ mot de passe doit avoir au moins :min 8 caractères.',
            "password.confirmed" => 'Les mots de passe ne sont pas conforment',
            // "password_confirmation.required" => ' le champ confirmation mot de passe est requis',
            'telephone.regex' => 'Le champ numéro de téléphone doit être au format spécifié.',
            'genre.required' => 'Le champ genre est requis.',
            'genre.in' => 'Le genre doit être Homme ou Femme.',
            'adresse.required' => 'Le champ adresse est requis.',
           'etat.sometimes' => 'L\'état est optionnel.',
            'etat.string' => 'L\'état doit être une chaîne de caractères.',
            'etat.in' => 'L\'état doit être soit "actif" soit "inactif".',
            'role_nom.required' => 'Le rôle est obligatoire.',
           'role_nom.exists' => 'Ce rôle n\'existe pas dans le système.',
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
