<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Patients extends Authenticatable
{
    use HasFactory, Notifiable;

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'photo',
        'name',
        'last_name',
        'birth_date',
        'sanguin',
        'genre',
        'email',
        'phone',
        'emplacement',
        'postal_code',
        'nationalite',
        'taille',
        'poids',
        'password',
        'pays_id',
        'status',
        'ville_id',
    ];

    protected $table = 'patients';

    protected $primaryKey = 'id_patient';
}
