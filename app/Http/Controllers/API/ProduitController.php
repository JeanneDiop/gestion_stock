<?php

namespace App\Http\Controllers\API;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produit;
use App\Http\Requests\Produit\EditProduitRequest;
use App\Http\Requests\Produit\CreateProduitRequest;

class ProduitController extends Controller
{
    /*public function store(CreateProduitRequest $request)
{
    try {

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => "Non autorisé"
            ], 403);
        }

        $produit = new Produit();
        $produit->nomproduit = $request->nomproduit;
        $produit->description = $request->description;
        $produit->image = $request->image ?? null;
        $produit->etat = $request->etat ?? 'Disponible';
        $produit->categorie_id = $request->categorie_id;
        $produit->fournisseur_id = $request->fournisseur_id;
        $produit->save();

        return response()->json([
            'status_code' => 201,
            'status_message' => 'Produit ajouté avec succès',
            'data' => $produit
        ], 201);

    } catch (\Exception $e) {

        return response()->json([
            'message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ], 500);
    }
}
    */

public function store(CreateProduitRequest $request)
{
    try {

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => "Non autorisé"
            ], 403);
        }
        

        // 1. Création du produit
        $produit = new Produit();
        $produit->nomproduit = $request->nomproduit;
        $produit->description = $request->description;
        $produit->image = $request->image ?? null;
        $produit->etat = $request->etat ?? 'Disponible';
        $produit->categorie_id = $request->categorie_id;
        $produit->fournisseur_id = $request->fournisseur_id;
        $produit->save();
        return response()->json([
            'status_code' => 201,
            'status_message' => 'Produit créé avec succès',
            'data' => $produit,
        ], 201);

    } catch (\Exception $e) {

        return response()->json([
            'message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ], 500);
    }
}
        public function update(CreateProduitRequest $request, $id)
{
    try {

        if (Auth::check()) {

            $produit = Produit::find($id);

            if (!$produit) {
                return response()->json([
                    'status_code' => 404,
                    'status_message' => 'Produit introuvable'
                ], 404);
            }

            $produit->nomproduit = $request->nomproduit;
            $produit->description = $request->description;
            $produit->image = $request->image;
            $produit->etat = $request->etat ?: 'Disponible';
            $produit->categorie_id = $request->categorie_id;
            $produit->fournisseur_id = $request->fournisseur_id;

            $produit->save();

            return response()->json([
                'status_code' => 200,
                'status_message' => 'Produit mis à jour avec succès',
                'data' => $produit
            ]);

        } else {

            return response()->json([
                'status_code' => 403,
                'status_message' => 'Vous n\'êtes pas autorisé.'
            ], 403);
        }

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

        $produit = Produit::find($id);

        if (!$produit) {
            return response()->json([
                'status_code' => 404,
                'status_message' => 'Produit introuvable'
            ], 404);
        }

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Produit trouvé',
            'data' => $produit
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

        $produits = Produit::all();

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Liste des produits récupérée avec succès',
            'data' => $produits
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

        if (Auth::check()) {

            $produit = Produit::find($id);

            if (!$produit) {
                return response()->json([
                    'status_code' => 404,
                    'status_message' => 'Produit introuvable'
                ], 404);
            }

            $produit->delete();

            return response()->json([
                'status_code' => 200,
                'status_message' => 'Produit supprimé avec succès'
            ]);

        } else {

            return response()->json([
                'status_code' => 403,
                'status_message' => 'Vous n\'êtes pas autorisé.'
            ], 403);
        }

    } catch (\Exception $e) {

        return response()->json([
            'status_code' => 500,
            'status_message' => $e->getMessage()
        ], 500);
    }
}
}
