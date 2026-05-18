<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationPersonnalise extends Model
{
    protected $fillable = [
        'motif_personnalise',
        'tarif_personnalise',
        'date_personnalise',
        'time_personnalise',
        'meet_personnalise',
        'statut_personnalise',
        'doctor_id',
        'patient_id',
    ];

    protected $table = 'consultation_personnalisee';

    protected $primaryKey = 'id_consultation_personnalisee';
}
