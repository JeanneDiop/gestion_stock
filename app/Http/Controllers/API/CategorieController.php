<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Categorie\EditCategorieRequest;
use App\Http\Requests\Categorie\CreateCategorieRequest;

class CategorieController extends Controller
{
    
/**
 * @summary Cet endpoint exécute une action spécifique
 * D'autres commentaires peuvent être ajoutés ici.
 */
    public function index()
    {
      try {
        return response()->json([
          'status_code' => 200,
          'status_message' => 'tous les categories ont été recupéré',
          'data' => Categorie::all(),
        ]);
      } catch (Exception $e) {
        return response()->json($e);
      }
    }

   
    public function store(CreateCategorieRequest $request)
    {
        {
            try {
              $categorie = new Categorie();
              $categorie->nom= $request->nom;
              $categorie->description= $request->description;
              $categorie->save();
              return response()->json([
                'status_code' => 200,
                'status_message' => 'categorie a été ajouté',
                'data' => $categorie,
              ]);
            } catch (Exception $e) {
              return response()->json($e);
            }
          }
    }


    
    public function show(string $id)
    {
      try {
          $categorie = Categorie::findOrFail($id);
  
          return response()->json($categorie);
      } catch (Exception) {
          return response()->json(['message' => 'Désolé, pas de categorie trouvé.'], 404);
      }
  }

    public function update(EditCategorieRequest $request,$id)
    {
    try 
      {
        $categorie = Categorie::find($id);
        $categorie->nom = $request->nom;
        $categorie->description = $request->description;
        $categorie->save();
        return response()->json([
            'status_code' => 200,
            'status_message' => 'categorie a été modifié avec succés',
            'data' => $categorie
            ]);
          } catch (Exception $e) {
         return response()->json($e);
         }
    }
        
    

    public function destroy(string $id)
  {
      try{
        $categorie = Categorie::findOrFail($id);

        $categorie->delete();
  
        return response()->json([
          'status_code' => 200,
          'status_message' => 'categorie a été supprimé avec succés',
          'data' => $categorie
        ]);

      }catch (Exception $e) {
        return response()->json($e);

      }
     
  }
}