<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle représentant un dossier annuel de suivi fiscal.
 */
class DossierSuivi extends Model
{
    protected $table = 'dossier_suivi';

    protected $fillable = [
        'nom_entreprise',
        'annee',
    ];
}
