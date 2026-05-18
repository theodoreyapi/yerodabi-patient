<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeBilan extends Model
{
    protected $fillable = [
        'libelle_type_bilan',
        'cout_type_bilan',
    ];

    protected $table = 'type_bilan';

    protected $primaryKey = 'id_type_bilan';
}
