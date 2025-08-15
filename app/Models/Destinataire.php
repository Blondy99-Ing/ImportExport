<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destinataire extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'adresse',
        'phone',
        'email',
    ];

    // Un destinataire peut recevoir plusieurs expéditions
    public function expeditions()
    {
        return $this->hasMany(Expedition::class, 'id_destinataire');
    }
}
