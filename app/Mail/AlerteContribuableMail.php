<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AlerteContribuableMail extends Mailable
{
    use Queueable, SerializesModels;

    public $titre;
    public $messageAlerte;
    public $lien;

    public function __construct($titre, $messageAlerte, $lien)
    {
        $this->titre = $titre;
        $this->messageAlerte = $messageAlerte;
        $this->lien = $lien;
    }

    public function build()
    {
        return $this->subject($this->titre)
            ->view('emails.alerte_contribuable');
    }
}
