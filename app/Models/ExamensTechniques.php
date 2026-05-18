<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamensTechniques extends Model
{
    protected $fillable = [
        'tarif_technique',
        'date_technique',
        'time_technique',
        'meet_technique',
        'statut_technique',
        'doctor_id',
        'patient_id',
        'examen_id',
    ];

    protected $table = 'examens_techniques';

    protected $primaryKey = 'id_examen_technique';
}
