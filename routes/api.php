<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\RoleController;
use App\Http\Controllers\API\ProduitController;
use App\Http\Controllers\API\VenteController;
use App\Http\Controllers\API\CommandeController;
use App\Http\Controllers\API\PayementventeController;
use App\Http\Controllers\API\FournisseurController;
use App\Http\Controllers\API\CategorieController;
use App\Http\Controllers\API\ClientController;
use App\Http\Controllers\API\StockController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        //Route::post('logout', [AuthController::class, 'logout']);
        //Route::post('refresh', [AuthController::class, 'refresh']);
    });
});


//---------------------gestion role------------------------
//ajouter role
Route::post('ajouter/role', [RoleController::class, 'store']);
//modifier role
Route::put('role/edit/{id}', [RoleController::class, 'update']);
//supprimer un role
Route::delete('role/{role}', [RoleController::class, 'destroy']);
//lister les roles
Route::get('role/lister', [RoleController::class, 'index']);
//recuper un role specifique
Route::get('role/{id}', [RoleController::class, 'show']);
//--------------------gestion categorie------------------
//ajouter categorie
Route::post('ajouter/categorie', [CategorieController::class, 'store']);
//modifier categporie
Route::put('categorie/edit/{id}', [CategorieController::class, 'update']);
//supprimer un categorie
Route::delete('categorie/supprimer/{categorie}', [CategorieController::class, 'destroy']);
//lister les categorie
Route::get('categorie/lister', [CategorieController::class, 'index']);
//recuper un  categorie
Route::get('categorie/{id}', [CategorieController::class, 'show']);
//-------------------------gestion produit-------------
//ajouter produit
Route::middleware(['auth:api', 'role_admin'])->group(function () {
    Route::post('ajouter/produit', [ProduitController::class, 'store']);
//ajouter stock
    Route::post('stock/create', [StockController::class, 'store']);
    //modifier  stock
 Route::put('stock/edit/{stock}', [StockController::class, 'update']);
//lister les stock
});

//modifier produit
Route::put('produit/edit/{id}', [ProduitController::class, 'update']);
//supprimer un produit
Route::delete('produit/supprimer/{produit}', [ProduitController::class, 'destroy']);
//lister les produit
Route::get('produits/lister', [ProduitController::class, 'index']);
//afficher un produit
Route::get('produit/{id}', [ProduitController::class, 'show']);
//-------------------------gestion vente ----------------------
//ajouter Vente
//Route::post('vente/create', [VenteController::class, 'store']);
//modifier  vente
 //Route::put('vente/edit/{vente}', [VenteController::class, 'update']);
//lister les ventes
//Route::get('vente/lister', [VenteController::class, 'index']);
//afficher vente
//Route::get('vente/detail/{id}', [VenteController::class, 'show']);
//supprimer  vente
//Route::delete('vente/supprimer/{id}', [VenteController::class, 'destroy']);
//recuperer les 5 dernier vente
//Route::get('vente/derniereVente', [VenteController::class, 'dernieresVentes']);
//------------------------gestion commande--------------------
Route::post('commande/create', [CommandeController::class, 'store']);
//modifier  commande
 Route::put('commande/edit/{commande}', [CommandeController::class, 'update']);
//lister les commande
Route::get('commande/lister', [CommandeController::class, 'index']);
//afficher commande
Route::get('commande/detail/{id}', [CommandeController::class, 'show']);
//supprimer  commande
Route::delete('commande/supprimer/{id}', [CommandeController::class, 'destroy']);
//-----------------------gestion stock---------------------------


Route::get('stock/lister', [StockController::class, 'index']);
//afficher stock
Route::get('stock/detail/{id}', [StockController::class, 'show']);
//supprimer  stock
Route::delete('stock/supprimer/{id}', [StockController::class, 'destroy']);
//------------------gestion founisseur---------------------------------------
Route::post('fournisseur/create', [FournisseurController::class, 'store']);
//modifier fournisseur
 Route::put('fournisseur/edit/{commande}', [FournisseurController::class, 'update']);
//lister les fournisseur
Route::get('fournisseur/lister', [FournisseurController::class, 'index']);
//afficher fournisseur
Route::get('fournisseur/detail/{id}', [FournisseurController::class, 'show']);
//supprimer  fournisseur
Route::delete('fournisseur/supprimer/{id}', [FournisseurController::class, 'destroy']);
//----------------------------gestion client--------------------------
Route::post('client/create', [ClientController::class, 'store']);
//modifier client
 Route::put('client/edit/{client}', [ClientController::class, 'update']);
//lister les client
Route::get('client/lister', [ClientController::class, 'index']);
//afficher client
Route::get('client/detail/{id}', [ClientController::class, 'show']);
//supprimer  client
Route::delete('client/supprimer/{id}', [ClientController::class, 'destroy']);

Route::get('documentation', function () {
    return view('api-docs.index');
});
