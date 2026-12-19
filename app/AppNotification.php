<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle des notifications in-app d'échéances, documents et téléchargements.
 */
class AppNotification extends Model
{
    protected $table = 'app_notifications';

    protected $fillable = [
        'obligation_id',
        'user_id',
        'contribuable_id',
        'document_id',
        'type',
        'title',
        'message',
        'dedupe_key',
        'read_at',
    ];

    protected $dates = ['read_at'];

    /** Obligation fiscale éventuellement liée à l'alerte. */
    public function obligation()
    {
        return $this->belongsTo(Obligation::class);
    }

    /** Document GED éventuellement lié à l'alerte. */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    /** Contribuable éventuellement lié à l'alerte. */
    public function contribuable()
    {
        return $this->belongsTo(Contribuable::class);
    }

    /** Filtre les notifications non encore marquées comme lues. */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /** Formate la notification pour le front-end et l'espace contribuable. */
    public function toFront()
    {
        $tone = $this->type === 'retard' ? 'late' : 'warn';

        return [
            'id'            => $this->id,
            'key'           => $this->dedupe_key,
            'obligation_id' => $this->obligation_id,
            'document_id'   => $this->document_id,
            'url'           => $this->document_id
                ? url('/documents/'.$this->document_id.'/fichier')
                : ($this->obligation_id ? url('/espace-contribuable') : null),
            'tone'          => $tone,
            'type'          => $this->type,
            'title'         => $this->title,
            'text'          => $this->message,
            'when'          => $this->created_at ? $this->created_at->format('d/m/Y H:i') : '—',
            'unread'        => is_null($this->read_at),
        ];
    }
}
