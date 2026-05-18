<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaladieIdentifie extends Model
{
    protected $fillable = [
        'tarif_technique',
        'date_technique',
        'time_technique',
        'meet_technique',
        'statut_technique',
        'doctor_id',
        'patient_id',
        'maladie_id',
    ];

    protected $table = 'maladie_identifie';

    protected $primaryKey = 'id_maladie_identifie';
}
