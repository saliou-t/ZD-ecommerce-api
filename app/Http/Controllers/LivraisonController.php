<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreLivraisonRequest;
use App\Http\Requests\UpdateLivraisonRequest;

class LivraisonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $livraisons = Livraison::with('zone')->get();
        return $this->customJsonResponse("Listes des livraisons récupérées : ", $livraisons);
    }

     // affichege des commandes selon de etat_commande
     public function indexByEtat($etat_livraison)
     {
         // Récupérer toutes les livraisons avec l'etat
         $livraisons = Livraison::with(['user', 'paiement', 'zone'])
             ->where('etat_livraison', $etat_livraison)
             ->get();
         return $this->customJsonResponse('Liste des livraisons avec état '.$etat_livraison, $livraisons);
     }

     public function takeLivraison($id, Request $request) {
    
        // Trouver la livraison par son ID
        $livraison = Livraison::find($id);
        if (!$livraison) {
            return response()->json([
                'error' => 'Livraison introuvable.',
            ], 404);
        }
    
        // Récupérer l'ID de l'utilisateur connecté (entier)
        $userId = Auth::id();
        if (!$userId) {
            return response()->json([
                'error' => 'Utilisateur non authentifié.',
            ], 401);
        }
    
        // Mettre à jour l'état de la livraison et l'utilisateur qui a pris en charge
        $livraison->etat_livraison = 'en_cours'; // Change l'état automatiquement à 'en_cours'
        $livraison->user_id = $userId; // Assigner l'ID de l'utilisateur connecté
        $livraison->save();
    
        // Réponse JSON personnalisée avec succès
        return $this->customJsonResponse('État de la commande modifié à "en cours" avec succès', $livraison);
    }

    public function markAsDelivered($id, Request $request) {
    
        // Trouver la livraison par son ID
        $livraison = Livraison::find($id);
        if (!$livraison) {
            return response()->json([
                'error' => 'Livraison introuvable.',
            ], 404);
        }
    
        // Récupérer l'ID de l'utilisateur connecté
        $userId = Auth::id();
        if (!$userId) {
            return response()->json([
                'error' => 'Utilisateur non authentifié.',
            ], 401);
        }
    
        // Vérifier si l'utilisateur qui a pris en charge la livraison est le même que celui connecté
        if ($livraison->user_id !== $userId) {
            return response()->json([
                'error' => 'Vous n\'êtes pas autorisé à marquer cette livraison comme livrée.',
            ], 403); // 403 Forbidden
        }
    
        // Mettre à jour l'état de la livraison à "livré"
        $livraison->etat_livraison = 'livre';
        $livraison->save();
    
        // Réponse JSON avec succès
        return $this->customJsonResponse('La livraison a été marquée comme livrée avec succès', $livraison);
    }

    public function myDeliveries(){
        // Auth user
        $user = Auth::user();
        // Récupérer toutes les commandes avec leurs utilisateurs et produits associés
        $livraisons = Livraison::where('user_id', $user->id)->with(['user', 'zone', 'paiement'])->get();
        return $this->customJsonResponse('Liste des livraisons', $livraisons);
    }
    
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLivraisonRequest $request)
    {
        // considerer la date d'aujourd'hui comme date_livraison
        $request->merge(['date_livraison' => now()]);

        $livraison = Livraison::create($request->all());
        return $this->customJsonResponse("La livraison a bien été crée", $livraison);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $livraison = Livraison::with('zone')->findOrFail($id);
        if (!$livraison) {
            return $this->customJsonResponse("La livraison n'existe pas", 404);
        }

        return $this->customJsonResponse("La livraison a bien été récupérée", $livraison);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Livraison $livraison)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLivraisonRequest $request, Livraison $livraison)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livraison $livraison)
    {
        //
    }
}
