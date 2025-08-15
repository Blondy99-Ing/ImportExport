<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expediteur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'adresse',
        'phone',
        'email',
    ];

    // Un expéditeur peut avoir plusieurs expéditions
    public function expeditions()
    {
        return $this->hasMany(Expedition::class, 'id_expediteur');
    }
}
