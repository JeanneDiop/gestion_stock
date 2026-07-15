<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fournisseur;
use Exception;
use App\Http\Requests\Fournisseur\EditFournisseurRequest;
use App\Http\Requests\Fournisseur\CreateFournisseurRequest;

class FournisseurController extends Controller
{
     public function store(CreateFournisseurRequest $request)
    {
        {
            try {
            
              $fournisseur = new Fournisseur();
              $fournisseur->nom= $request->nom;
              $fournisseur->prenom= $request->prenom;
              $fournisseur->telephone= $request->telephone;
              $fournisseur->email= $request->email;
              $fournisseur->password= $request->password;
              $fournisseur->genre = $request->genre;
             $fournisseur->nom_entreprise= $request->nom_entreprise ?? NULL;
              $fournisseur->adresse= $request->adresse;
             $fournisseur->site_web= $request->site_web ?? NULL;
             $fournisseur->statut= $request->statut ;
            $fournisseur->save();
              return response()->json([
                'status_code' => 200,
                'status_message' => 'client a été ajouté',
                'data' => $fournisseur,
              ]);
            } catch (Exception $e) {
              return response()->json($e);
            }
          }

         
      
    }
    public function update(EditFournisseurRequest $request, $id)
{
    try {

        $fournisseur = Fournisseur::find($id);

        if (!$fournisseur) {
            return response()->json([
                'status_code' => 404,
                'status_message' => 'Fournisseur introuvable'
            ], 404);
        }

        $fournisseur->nom = $request->nom;
        $fournisseur->prenom = $request->prenom;
        $fournisseur->telephone = $request->telephone;
        $fournisseur->email = $request->email;
        $fournisseur->password = $request->password;
        $fournisseur->genre = $request->genre;
        $fournisseur->nom_entreprise = $request->nom_entreprise ?? null;
        $fournisseur->adresse = $request->adresse;
        $fournisseur->site_web = $request->site_web ?? null;
        $fournisseur->statut = $request->statut;

        $fournisseur->save();

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Fournisseur mis à jour avec succès',
            'data' => $fournisseur
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status_code' => 500,
            'status_message' => $e->getMessage()
        ], 500);
    }
}
public function show($id)
{
    try {

        $fournisseur = Fournisseur::find($id);

        if (!$fournisseur) {
            return response()->json([
                'status_code' => 404,
                'status_message' => 'Fournisseur introuvable'
            ], 404);
        }

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Fournisseur trouvé',
            'data' => $fournisseur
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status_code' => 500,
            'status_message' => $e->getMessage()
        ], 500);
    }
}
public function index()
{
    try {

        $fournisseurs = Fournisseur::all();

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Liste des fournisseurs récupérée avec succès',
            'data' => $fournisseurs
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status_code' => 500,
            'status_message' => $e->getMessage()
        ], 500);
    }
}
public function destroy($id)
{
    try {

        $fournisseur = Fournisseur::find($id);

        if (!$fournisseur) {
            return response()->json([
                'status_code' => 404,
                'status_message' => 'Fournisseur introuvable'
            ], 404);
        }

        $fournisseur->delete();

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Fournisseur supprimé avec succès'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status_code' => 500,
            'status_message' => $e->getMessage()
        ], 500);
    }
}                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             
}
