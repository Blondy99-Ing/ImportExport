<?php

namespace App\Http\Controllers;

use App\Models\Expedition;
use App\Models\Expediteur;
use App\Models\Destinataire;
use App\Models\Colis;
use App\Models\Historique;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExpeditionController extends Controller
{
    /**
     * Affiche la liste des expéditions avec le formulaire caché par défaut
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $expeditions = Expedition::with('expediteur', 'destinataire', 'colis')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Pas d'expédition sélectionnée par défaut pour l'édition
        $expedition = null;
        
        return view('admin.expeditions.index', compact('expeditions', 'expedition'));
    }

    /**
     * Récupère une expédition et affiche la vue index avec les données pour édition
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $expeditions = Expedition::with('expediteur', 'destinataire', 'colis')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        $expedition = Expedition::with('expediteur', 'destinataire', 'colis')->findOrFail($id);
        
        // Retourne la vue index avec l'expédition à modifier
        return view('admin.expeditions.index', compact('expeditions', 'expedition'));
    }

    /**
     * Enregistre une nouvelle expédition dans la base de données
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'expediteur_phone' => 'required',
            'destinataire_phone' => 'required',
            'colis_type' => 'required',
        ]);

        // Rechercher ou créer l'expéditeur
        $expediteur = Expediteur::firstOrCreate(
            ['phone' => $request->expediteur_phone],
            [
                'nom' => $request->expediteur_nom,
                'prenom' => $request->expediteur_prenom,
                'adresse' => $request->expediteur_adresse,
                'email' => $request->expediteur_email,
            ]
        );

        // Rechercher ou créer le destinataire
        $destinataire = Destinataire::firstOrCreate(
            ['phone' => $request->destinataire_phone],
            [
                'nom' => $request->destinataire_nom,
                'prenom' => $request->destinataire_prenom,
                'adresse' => $request->destinataire_adresse,
                'email' => $request->destinataire_email,
            ]
        );

        // Créer le colis
        $colis = Colis::create([
            'type' => $request->colis_type,
            'description' => $request->colis_description,
            'poids' => $request->colis_poids,
            'quantite' => $request->colis_quantite,
            'longitude' => $request->colis_longitude,
            'latitude' => $request->colis_latitude,
        ]);

        // Générer automatiquement un numéro de suivi unique
        $numero_suivi = strtoupper('EXP-' . Str::random(8));

        // Créer l'expédition
        $expedition = Expedition::create([
            'numero_suivi_colis' => $numero_suivi,
            'id_expediteur' => $expediteur->id,
            'id_destinataire' => $destinataire->id,
            'id_colis' => $colis->id,
            'ville_origine' => $request->ville_origine,
            'pays_origine' => $request->pays_origine,
            'ville_destination' => $request->ville_destination,
            'pays_destination' => $request->pays_destination,
            'date_ramassage' => $request->date_ramassage,
            'heure_ramassage' => $request->heure_ramassage,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'date_livraison_prevue' => $request->date_livraison_prevue,
            'delai_livraison_prevue' => $request->delai_livraison_prevue,
            'statut' => 'En attente',
            'emplacement_actuel' => $request->ville_origine,
        ]);

        // Créer un premier historique basé sur les données du colis
        Historique::create([
            'id_expedition' => $expedition->id,
            'commentaire' => 'Expédition créée',
            'statut' => 'En attente',
            'emplacement_actuel' => $request->ville_origine,
            'longitude' => $colis->longitude,
            'latitude' => $colis->latitude,
        ]);

        // Redirection avec message de succès
        return redirect()->route('expeditions.index')->with('success', 'Expédition enregistrée avec succès.');
    }

    /**
     * Met à jour une expédition existante
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $expedition = Expedition::findOrFail($id);
        
        // Mettre à jour les données de l'expéditeur
        if ($expedition->expediteur) {
            $expedition->expediteur->update([
                'nom' => $request->expediteur_nom,
                'prenom' => $request->expediteur_prenom,
                'phone' => $request->expediteur_phone,
                'adresse' => $request->expediteur_adresse,
                'email' => $request->expediteur_email,
            ]);
        }
        
        // Mettre à jour les données du destinataire
        if ($expedition->destinataire) {
            $expedition->destinataire->update([
                'nom' => $request->destinataire_nom,
                'prenom' => $request->destinataire_prenom,
                'phone' => $request->destinataire_phone,
                'adresse' => $request->destinataire_adresse,
                'email' => $request->destinataire_email,
            ]);
        }
        
        // Mettre à jour les données du colis
        if ($expedition->colis) {
            $expedition->colis->update([
                'type' => $request->colis_type,
                'description' => $request->colis_description,
                'poids' => $request->colis_poids,
                'quantite' => $request->colis_quantite,
                'longitude' => $request->colis_longitude,
                'latitude' => $request->colis_latitude,
            ]);
        }

        // Mettre à jour l'expédition elle-même
        $expedition->update([
            'ville_origine' => $request->ville_origine,
            'pays_origine' => $request->pays_origine,
            'ville_destination' => $request->ville_destination,
            'pays_destination' => $request->pays_destination,
            'date_ramassage' => $request->date_ramassage,
            'heure_ramassage' => $request->heure_ramassage,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'date_livraison_prevue' => $request->date_livraison_prevue,
            'delai_livraison_prevue' => $request->delai_livraison_prevue,
            'statut' => $request->statut ?? $expedition->statut,
        ]);
        
        // Ajouter une entrée dans l'historique
        Historique::create([
            'id_expedition' => $expedition->id,
            'commentaire' => 'Expédition mise à jour',
            'statut' => $expedition->statut,
            'emplacement_actuel' => $expedition->emplacement_actuel,
            'longitude' => $expedition->colis->longitude,
            'latitude' => $expedition->colis->latitude,
        ]);

        return redirect()->route('expeditions.index')->with('success', 'Expédition modifiée avec succès.');
    }

    /**
     * Supprime une expédition
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $expedition = Expedition::findOrFail($id);
        $expedition->delete();

        return redirect()->route('expeditions.index')->with('success', 'Expédition supprimée.');
    }

    /**
     * Recherche un utilisateur par téléphone ou email
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function findUser(Request $request)
    {
        $user = Expediteur::where('phone', $request->phone)
            ->orWhere('email', $request->email)
            ->first();

        if (!$user) {
            $user = Destinataire::where('phone', $request->phone)
                ->orWhere('email', $request->email)
                ->first();
        }

        return response()->json($user);
    }
}