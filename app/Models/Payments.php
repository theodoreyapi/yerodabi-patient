<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    protected $fillable = [
        'libelle',
        'taille',
        'document',
        'type',
        'description',
        'dossier_id',
    ];

    protected $table = 'documents';

    protected $primaryKey = 'id_document';
}
