<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expedition extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_suivi_colis',
        'emplacement_actuel',
        'ville_origine',
        'pays_origine',
        'ville_destination',
        'pays_destination',
        'date_ramassage',
        'heure_ramassage',
        'date_depart',
        'heure_depart',
        'date_livraison_prevue',
        'delai_livraison_prevue',
        'statut',
        'id_colis',
        'id_expediteur',
        'id_destinataire',
    ];

    // Une expédition appartient à un expéditeur
    public function expediteur()
    {
        return $this->belongsTo(Expediteur::class, 'id_expediteur');
    }

    // Une expédition appartient à un destinataire
    public function destinataire()
    {
        return $this->belongsTo(Destinataire::class, 'id_destinataire');
    }

    // Une expédition concerne un colis
    public function colis()
    {
        return $this->belongsTo(Colis::class, 'id_colis');
    }

    // Une expédition a plusieurs historiques
    public function historiques()
    {
        return $this->hasMany(Historique::class, 'id_expedition');
    }
}
