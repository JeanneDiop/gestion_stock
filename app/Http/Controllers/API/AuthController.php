<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\User\CreateUserRequest;
use Illuminate\Support\Facades\Hash;



class AuthController extends Controller
{
   

   public function register(CreateUserRequest $request)
  {
      try {
        // if (auth()->user()->role_nom == admin) {
        $user = new User();
        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->email = $request->email;
         $user->username = $request->username ?? null;
        $user->password = Hash::make($request->password);
        $user->telephone = $request->telephone;
        $user->genre = $request->genre;
        $user->etat = $request->etat ?:'actif';
        $user->adresse = $request->adresse;
        $user->role_nom = $request->role_nom;
        $user->save();
  
        return response()->json([
          'status_code' => 200,
          'status_message' => 'user a été ajouté',
          'data' => $user
        ]);

    // }else {
    //         // Un utilisateur avec un role_id différent de 1 n'a pas le droit de modifier
    //         return response()->json([
    //             'status_code' => 403,
    //             'status_message' => "Vous n'avez pas la permission d'ajouter cet utilisateur",
    //         ]);
    //     }
      } catch (Exception $e) {
        return response()->json($e);
      }
  }
  

public function login()
{
    $email = request('email');
    $username = request('username');
    $password = request('password');

    // Cherche utilisateur par email OU username
    $user = User::where('email', $email)
                ->orWhere('username', $username)
                ->first();

    if (!$user) {
        return response()->json([
            'error' => 'Utilisateur introuvable'
        ], 404);
    }

    if ($user->etat !== 'actif') {
        return response()->json([
            'error' => 'Compte inactif'
        ], 403);
    }

    if (!in_array($user->role_nom, ['admin', 'vendeur', 'superviseur'])) {
        return response()->json([
            'error' => 'Rôle non autorisé'
        ], 403);
    }

    // Credentials pour auth
    $credentials = [
        'password' => $password,
    ];

    if ($email) {
        $credentials['email'] = $email;
    } else {
        $credentials['username'] = $username;
    }

    $token = auth('api')->attempt($credentials);

    if (!$token) {
        return response()->json([
            'error' => 'Mot de passe incorrect'
        ], 401);
    }

    return $this->respondWithToken($token, $user);
}


protected function respondWithToken($token, $user)
{
    return response()->json([
        'access_token' => $token,
        'token_type' => 'bearer',
        'role' => $user->role_nom,
        'user' => $user
    ]);
}


}
