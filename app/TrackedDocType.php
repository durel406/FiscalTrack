<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modèle du catalogue des types d'obligations fiscales et sociales à suivre.
 */
class TrackedDocType extends Model
{
    use SoftDeletes;

    protected $table = 'tracked_doc_types';

    protected $fillable = ['nom', 'periodicite', 'organisme_defaut'];

    /** Statuts matriciels hérités liés à ce type d'obligation. */
    public function statuts()
    {
        return $this->hasMany(DeclarationStatut::class);
    }

    /** Obligations de suivi utilisant ce type. */
    public function obligations()
    {
        return $this->hasMany(Obligation::class);
    }

    /** Formate le type d'obligation pour l'interface JavaScript. */
    public function toFront()
    {
        return [
            'id'               => $this->id,
            'nom'              => $this->nom,
            'periodicite'      => $this->periodicite ?: 'libre',
            'organisme_defaut' => $this->organisme_defaut,
        ];
    }
}
