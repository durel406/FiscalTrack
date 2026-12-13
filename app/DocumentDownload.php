<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocumentDownload extends Model
{
    protected $fillable = ['document_id', 'contribuable_id', 'user_id'];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function contribuable()
    {
        return $this->belongsTo(Contribuable::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
