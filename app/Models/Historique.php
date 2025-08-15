<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_expedition',
        'commentaire',
        'emplacement_actuel',
        'statut',
        'longitude',
        'latitude',
    ];

    // Un historique appartient à une expédition
    public function expedition()
    {
        return $this->belongsTo(Expedition::class, 'id_expedition');
    }
}
