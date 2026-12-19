<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Historique et suivi des tentatives d'envoi d'e-mails transactionnels.
 */
class EmailDelivery extends Model
{
    protected $fillable = [
        'user_id',
        'contribuable_id',
        'obligation_id',
        'document_id',
        'event_type',
        'recipient',
        'status',
        'attempt_count',
        'event_key',
        'attempted_at',
        'sent_at',
        'error_message',
    ];

    protected $dates = ['attempted_at', 'sent_at'];

    /** Utilisateur destinataire de l'e-mail. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Document concerné par la notification e-mail, le cas échéant. */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    /** Obligation concernée par le rappel d'échéance, le cas échéant. */
    public function obligation()
    {
        return $this->belongsTo(Obligation::class);
    }
}
