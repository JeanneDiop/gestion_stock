<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Models\User;
use App\Models\Client;
use Illuminate\Http\Request;
use openApi\Annotations as OA;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\EditClientRequest;
use App\Http\Requests\Client\CreateClientRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use PHPUnit\TextUI\Configuration\IncludePathNotConfiguredException;


class ClientController extends Controller
{
    
    public function index()
    {
        try {
          return response()->json([
            'status_code' => 200,
            'status_message' => 'tous les clients ont été recupéré',
            'data' => Client::all(),
          ]);
        } catch (Exception $e) {
          return response()->json($e);
        }
      }

    
    public function store(CreateClientRequest $request)
    {
        {
            try {
               $lastClient = Client::orderBy('id', 'desc')->first();

               $nextNumber = $lastClient ? $lastClient->id + 1 : 1;
              $client = new Client();
              $client->nom= $request->nom;
              $client->prenom= $request->prenom;
              $client->code_client = 'C' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
              $client->genre = $request->genre;
              $client->telephone= $request->telephone ?? NULL;
              $client->adresse= $request->adresse ?? NULL;
              $client->ville= $request->ville ?? NULL;
              $client->pays= $request->pays ?? NULL;
              $client->save();
              return response()->json([
                'status_code' => 200,
                'status_message' => 'client a été ajouté',
                'data' => $client,
              ]);
            } catch (Exception $e) {
              return response()->json($e);
            }
          }

         
      
    }

  
    public function show(string $id)
    {
        try {
            $client = Client::findOrFail($id);
    
            return response()->json($client);
        } catch (Exception) {
            return response()->json(['message' => 'Désolé, pas de client trouvé.'], 404);
        }
    }
    

   
    public function update(EditClientRequest $request, $id)
    {
         
        try {
        $client = Client::find($id);
        if (!$client) {
            return response()->json([
                'status_code' => 404,
                'status_message' => 'Client introuvable'
            ], 404);
        }
        $client->nom= $request->nom;
        $client->prenom= $request->prenom;
        $client->genre = $request->genre;
        $client->telephone= $request->telephone;
        $client->adresse= $request->adresse;
        $client->ville= $request->ville;
        $client->pays= $request->pays;
        $client->update();
    
          return response()->json([
            'status_code' => 200,
            'status_message' => 'client a été modifié',
            'data' => $client
          ]);
        } catch (Exception $e) {
          return response()->json($e);
        }
      
        }

    
    public function destroy(string $id)
    {
      try{
        $client = Client::findOrFail($id);

        $client->delete();

        return response()->json([
          'status_code' => 200,
          'status_message' => 'client a été bien supprimer',
          'data' => $client
        ]);
      } catch (Exception $e) {
        return response()->json($e);
      }
    
      }
}
      
      

       
         