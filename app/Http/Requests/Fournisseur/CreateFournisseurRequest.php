<?php

namespace App\Http\Requests\Fournisseur;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateFournisseurRequest extends FormRequest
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
            'email' => ['required','string','email','max:255','regex:/^[A-Za-z]+[A-Za-z0-9._%+-]+@+[A-Za-z][A-Za-z0-9.-]+.[A-Za-z]{2,}$/'],
            'password' => 'required|min:8',
            'telephone' => ['required', 'regex:/^(77|78|76|70|75|33)\d{7}$/'],
            'genre' => ['required', 'string', Rule::in(['Homme', 'Femme'])],
            'adresse' => 'required|string',
            'statut' => ['sometimes', 'string', Rule::in(['actif', 'inactif'])],
             'nom_entreprise' => 'nullable|string|max:255',
            'site_web' => 'nullable|string|max:255',
            
        ];

            
    }
       public function messages()
{
    return [
        'nom.required' => 'Le champ nom est requis.',
        'nom.string' => 'Le champ nom doit être une chaîne de caractères.',
        'nom.max' => 'Le champ nom ne doit pas dépasser :max caractères.',

        'prenom.required' => 'Le champ prénom est requis.',
        'prenom.string' => 'Le champ prénom doit être une chaîne de caractères.',
        'prenom.max' => 'Le champ prénom ne doit pas dépasser :max caractères.',

        'email.required' => 'Le champ email est requis.',
        'email.string' => 'Le champ email doit être une chaîne de caractères.',
        'email.email' => 'Le champ email doit être une adresse email valide.',
        'email.max' => 'Le champ email ne doit pas dépasser :max caractères.',
        'email.regex' => 'Le format de l’email est invalide.',

        'password.required' => 'Le champ mot de passe est requis.',
        'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',

        'telephone.required' => 'Le champ numéro de téléphone est requis.',
        'telephone.regex' => 'Le numéro doit commencer par 77, 78, 76, 70, 75 ou 33 et contenir 9 chiffres.',

        'genre.required' => 'Le champ genre est requis.',
        'genre.string' => 'Le champ genre doit être une chaîne de caractères.',
        'genre.in' => 'Le genre doit être Homme ou Femme.',

        'adresse.required' => 'Le champ adresse est requis.',
        'adresse.string' => 'Le champ adresse doit être une chaîne de caractères.',

        'statut.string' => 'Le statut doit être une chaîne de caractères.',
        'statut.in' => 'Le statut doit être soit "actif" soit "inactif".',

       
        'nom_entreprise.string' => 'Le champ nom de l\'entreprise doit être une chaîne de caractères.',
        'nom_entreprise.max' => 'Le champ nom de l\'entreprise ne doit pas dépasser :max caractères.',

        'site_web.string' => 'Le site web doit être une chaîne de caractères.',
        'site_web.max' => 'Le site web ne doit pas dépasser :max caractères.',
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
