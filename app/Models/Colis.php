<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colis extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'description',
        'poids',
        'longitude',
        'latitude',
    ];

    // Un colis appartient à une expédition
    public function expedition()
    {
        return $this->hasOne(Expedition::class, 'id_colis');
    }
}
