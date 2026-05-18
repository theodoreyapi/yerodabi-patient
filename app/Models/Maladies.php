<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maladies extends Model
{
    protected $fillable = [
        'nom_maladie',
        'description',
    ];

    protected $table = 'maladies';

    protected $primaryKey = 'id_maladie';
}
