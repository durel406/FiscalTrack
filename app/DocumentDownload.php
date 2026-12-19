<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Journal des téléchargements de justificatifs par les contribuables.
 */
class DocumentDownload extends Model
{
    protected $fillable = ['document_id', 'contribuable_id', 'user_id'];

    /** Document téléchargé. */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    /** Contribuable ayant effectué le téléchargement. */
    public function contribuable()
    {
        return $this->belongsTo(Contribuable::class);
    }

    /** Compte utilisateur à l'origine du téléchargement. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
