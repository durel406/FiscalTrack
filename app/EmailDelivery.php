<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function obligation()
    {
        return $this->belongsTo(Obligation::class);
    }
}
