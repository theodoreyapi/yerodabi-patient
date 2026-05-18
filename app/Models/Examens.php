<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examens extends Model
{
    protected $fillable = [
        'libelle',
        'description',
    ];

    protected $table = 'examens';

    protected $primaryKey = 'id_examen';
}
