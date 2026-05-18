<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BilanSante extends Model
{
    protected $fillable = [
        'motif_bilan',
        'tarif_bilan',
        'date_bilan',
        'time_bilan',
        'meet_bilan',
        'statut_bilan',
        'doctor_id',
        'patient_id',
        'type_id',
    ];

    protected $table = 'bilan_sante';

    protected $primaryKey = 'id_bilan_sante';
}
