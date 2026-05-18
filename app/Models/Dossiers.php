<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dossiers extends Model
{
     protected $fillable = [
        'libelle',
        'code',
        'patient_id',
    ];

    protected $table = 'dossiers';

    protected $primaryKey = 'id_dossier';
}
