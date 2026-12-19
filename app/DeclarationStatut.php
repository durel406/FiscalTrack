<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle miroir conservé pour la compatibilité avec la matrice historique des déclarations.
 */
class DeclarationStatut extends Model
{
    protected $table = 'declaration_statuts';

    protected $fillable = ['contribuable_id', 'tracked_doc_type_id', 'statut'];

    /** Contribuable rattaché à cette cellule de matrice. */
    public function contribuable()
    {
        return $this->belongsTo(Contribuable::class);
    }

    /** Type d'obligation rattaché à cette cellule de matrice. */
    public function trackedDocType()
    {
        return $this->belongsTo(TrackedDocType::class);
    }
}