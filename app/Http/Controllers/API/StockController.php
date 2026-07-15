<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Http\Requests\Stock\CreateStockRequest;


class StockController extends Controller
{
   public function store(CreateStockRequest $request)
{
    try {

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'status_code' => 401,
                'status_message' => 'Non authentifié.'
            ], 401);
        }

        if ($user->etat !== 'actif') {
            return response()->json([
                'status_code' => 403,
                'status_message' => 'Compte inactif.'
            ], 403);
        }

        if (!in_array($user->role_nom, ['admin', 'vendeur', 'superviseur'])) {
            return response()->json([
                'status_code' => 403,
                'status_message' => 'Vous n\'êtes pas autorisé à créer un stock.'
            ], 403);
        }

        $stock = Stock::create([
            'quantite_entree' => $request->quantite_entree,
            'quantite_stock'  => $request->quantite_stock,
            'prix_achat'      => $request->prix_achat,
            'prix_vente'      => $request->prix_vente,
            'seuil_alerte'    => $request->seuil_alerte,
            'produit_id'      => $request->produit_id,
        ]);

        return response()->json([
            'status_code' => 201,
            'status_message' => 'Stock créé avec succès.',
            'data' => $stock
        ], 201);

    } catch (\Exception $e) {

        return response()->json([
            'status_code' => 500,
            'status_message' => 'Erreur serveur.',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function update(Request $request, $id)
{
    try {

        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'status_code' => 401,
                'message' => 'Non authentifié.'
            ], 401);
        }

        if (!in_array($user->role_nom, ['admin', 'vendeur', 'superviseur'])) {
            return response()->json([
                'status_code' => 403,
                'message' => 'Non autorisé.'
            ], 403);
        }

        $stock = Stock::find($id);

        if (!$stock) {
            return response()->json([
                'status_code' => 404,
                'message' => 'Stock introuvable.'
            ], 404);
        }

        // =========================
        // 1. AJOUT STOCK
        // =========================
        if ($request->type === 'ajout') {

            $stock->quantite_entree += $request->quantite_entree;
            $stock->quantite_stock += $request->quantite_entree;
        }

        // =========================
        // 2. CORRECTION
        // =========================
        if ($request->type === 'correction') {

            $ancienne = $stock->quantite_entree;
            $nouvelle = $request->quantite_entree;

            $diff = $nouvelle - $ancienne;

            $stock->quantite_entree = $nouvelle;
            $stock->quantite_stock += $diff;
        }

        // =========================
        // PRIX / SEUIL
        // =========================
        if ($request->prix_achat) {
            $stock->prix_achat = $request->prix_achat;
        }

        if ($request->prix_vente) {
            $stock->prix_vente = $request->prix_vente;
        }

        if ($request->seuil_alerte) {
            $stock->seuil_alerte = $request->seuil_alerte;
        }

        $stock->save();

        return response()->json([
            'status_code' => 200,
            'message' => 'Stock mis à jour avec succès.',
            'data' => $stock
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status_code' => 500,
            'message' => 'Erreur serveur.',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function show($id)
{
    try {

        
        $stock = Stock::with('produit')->find($id);

        if (!$stock) {
            return response()->json([
                'status_code' => 404,
                'message' => 'Stock introuvable.'
            ], 404);
        }

        return response()->json([
            'status_code' => 200,
            'data' => $stock
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status_code' => 500,
            'message' => 'Erreur serveur.',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function index()
{
    try {

        $stocks = Stock::with('produit')->get();

        return response()->json([
            'status_code' => 200,
            'data' => $stocks
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status_code' => 500,
            'message' => 'Erreur serveur.',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
