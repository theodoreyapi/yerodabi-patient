<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicaments extends Model
{
    protected $fillable = [
        'nom_medicament',
        'principe_actif',
        'image',
        'notice',
        'price',
    ];

    protected $table = 'medicaments';

    protected $primaryKey = 'id_medicament';
}
