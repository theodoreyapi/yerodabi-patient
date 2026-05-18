<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarifs extends Model
{
    protected $fillable = [
        'type_tarif',
        'montant_tarif',
        'subscription',
        'lien',
        'description',
        'statut',
    ];

    protected $table = 'tarifs';

    protected $primaryKey = 'id_tarif';
}
