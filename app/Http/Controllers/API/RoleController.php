<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use Exception;
use App\Http\Requests\Role\CreateRoleRequest;
use App\Http\Requests\Role\EditRoleRequest;
      

class RoleController extends Controller
{
 
    public function store(CreateRoleRequest $request)
  {
      try {
        // if (auth()->user()->role_id == 1) {
        $role = new Role();
        $role->nom = $request->nom;
        $role->save();
  
        return response()->json([
          'status_code' => 200,
          'status_message' => 'role a été ajouté',
          'data' => $role
        ]);

      } catch (Exception $e) {
        return response()->json($e);
      }
  }
  public function update(EditRoleRequest $request, $id)
{
    try {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'status_code' => 404,
                'status_message' => 'Role introuvable'
            ]);
        }

        $role->nom = $request->nom;
        $role->save();

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Role mis à jour avec succès',
            'data' => $role
        ]);

    } catch (Exception $e) {
        return response()->json([
            'status_code' => 500,
            'status_message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ]);
    }
}

public function destroy($id)
{
    try {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'status_code' => 404,
                'status_message' => 'Role introuvable'
            ]);
        }

        $role->delete();

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Role supprimé avec succès'
        ]);

    } catch (Exception $e) {
        return response()->json([
            'status_code' => 500,
            'status_message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ]);
    }
}
public function index()
{
    try {
        $roles = Role::all();

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Liste des rôles récupérée avec succès',
            'data' => $roles
        ]);

    } catch (Exception $e) {
        return response()->json([
            'status_code' => 500,
            'status_message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ]);
    }
}
public function show($id)
{
    try {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'status_code' => 404,
                'status_message' => 'Role introuvable'
            ]);
        }

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Role récupéré avec succès',
            'data' => $role
        ]);

    } catch (Exception $e) {
        return response()->json([
            'status_code' => 500,
            'status_message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ]);
    }
}
}
