<?php

namespace App\Http\Controllers\API;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\Stock;
use App\Models\CommandeProduit;
use App\Http\Requests\Commande\EditCommandeRequest;
use App\Http\Requests\Commande\CreateCommandeRequest;


class CommandeController extends Controller
{
public function store(CreateCommandeRequest $request)
{
    $commande = null;

    DB::transaction(function () use ($request, &$commande) {

        $montantTotal = 0;

        $dernierCommande = Commande::latest('id')->first();

        if ($dernierCommande) {
            $dernierNumero = intval(substr($dernierCommande->numerocommande, 3));
            $nouveauNumero = $dernierNumero + 1;
        } else {
            $nouveauNumero = 1;
        }

        $numeroCommande = 'CMD' . str_pad($nouveauNumero, 5, '0', STR_PAD_LEFT);

        $commande = Commande::create([
            'numerocommande'  => $numeroCommande,
            'datecommande'    => $request->datecommande,
            'client_id'       => $request->client_id,
            'note'            => $request->note,
            'status'          => 'En attente',
            'montantcommande' => 0,
        ]);

        foreach ($request->produits as $item) {

            $stock = Stock::findOrFail($item['stock_id']);

            if ($stock->quantite_stock < $item['quantite_sortie']) {
                throw new \Exception('Stock insuffisant.');
            }

            $prixVente = $item['prix_vente'] ?? $stock->prix_vente;

            $totalLigne = $prixVente * $item['quantite_sortie'];
            $montantTotal += $totalLigne;
    CommandeProduit::create([
    'commande_id'     => $commande->id,
    'produit_id'      => $item['produit_id'],
    'stock_id'        => $item['stock_id'],
    'prix_vente'      => $prixVente,
    'quantite_sortie' => $item['quantite_sortie'],
]);

            $stock->decrement('quantite_stock', $item['quantite_sortie']);
        }

        $commande->update([
            'montantcommande' => $montantTotal
        ]);
    });


    
    $commande->load([
    'client',
    'commandeProduits.produit',
    'commandeProduits.stock'
]);


    return response()->json([
        'message' => 'Commande enregistrée avec succès.',
        'commande' => $commande
    ], 201);
}
public function update(CreateCommandeRequest $request, Commande $commande)
{
    DB::transaction(function () use ($request, $commande) {

        $montantTotal = 0;

        // 1 - Remettre les anciennes quantités dans le stock
        foreach ($commande->commandeProduits as $ancienneLigne) {

            $stock = Stock::find($ancienneLigne->stock_id);

            if ($stock) {
                $stock->increment(
                    'quantite_stock',
                    $ancienneLigne->quantite_sortie
                );
            }
        }

        // 2 - Supprimer les anciennes lignes de commande
        $commande->commandeProduits()->delete();


        // 3 - Mettre à jour les informations de la commande
        $commande->update([
            'datecommande' => $request->datecommande,
            'client_id'    => $request->client_id,
            'note'         => $request->note,
            'status'       => $request->status ?? $commande->status,
        ]);


        // 4 - Créer les nouvelles lignes
        foreach ($request->produits as $item) {

            $stock = Stock::findOrFail($item['stock_id']);

            if ($stock->quantite_stock < $item['quantite_sortie']) {
                throw new \Exception(
                    'Stock insuffisant pour le produit.'
                );
            }


            // Si le prix est envoyé, on garde ce prix.
            // Sinon on prend le prix actuel du stock.
            $prixVente = $item['prix_vente'] ?? $stock->prix_vente;


            $totalLigne = $prixVente * $item['quantite_sortie'];

            $montantTotal += $totalLigne;


            CommandeProduit::create([
                'commande_id'     => $commande->id,
                'produit_id'      => $item['produit_id'],
                'stock_id'        => $item['stock_id'],
                'prix_vente'      => $prixVente,
                'quantite_sortie' => $item['quantite_sortie'],
            ]);


            // Retirer du stock
            $stock->decrement(
                'quantite_stock',
                $item['quantite_sortie']
            );
        }


        // 5 - Mettre à jour le montant total
        $commande->update([
            'montantcommande' => $montantTotal
        ]);
    });


    $commande->load([
        'client',
        'commandeProduits.produit',
        'commandeProduits.stock'
    ]);


    return response()->json([
        'message' => 'Commande modifiée avec succès.',
        'commande' => $commande
    ], 200);
}


public function show($id)
{
    try {

        $commande = Commande::with([
            'client',
            'commandeProduits.produit.categorie',
            'commandeProduits.produit.fournisseur',
            'commandeProduits.stock'
        ])->findOrFail($id);

        return response()->json([
            'message' => 'Détail complet de la commande',
            'data' => $commande
        ], 200);

    } catch (ModelNotFoundException $e) {

        return response()->json([
            'message' => 'Commande introuvable'
        ], 404);

    } catch (\Exception $e) {

        return response()->json([
            'message' => 'Erreur lors de la récupération de la commande',
            'error' => $e->getMessage()
        ], 500);
    }
}




public function index()
{
    try {

        $commandes = Commande::with([
            'client',
            'commandeProduits.produit.categorie',
            'commandeProduits.produit.fournisseur',
            'commandeProduits.stock'
        ])->orderBy('id', 'desc')->get();

        return response()->json([
            'message' => 'Liste des commandes récupérée avec succès.',
            'commandes' => $commandes
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'message' => 'Erreur lors de la récupération des commandes.',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function destroy(string $id)
    {
      try{
        $client = Commande::findOrFail($id);

        $client->delete();

        return response()->json([
          'status_code' => 200,
          'status_message' => 'commande a été bien supprimer',
          'data' => $client
        ]);
      } catch (Exception $e) {
        return response()->json($e);
      }
    
      }
}
