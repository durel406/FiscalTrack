<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Courriel générique d'alerte ou d'activation envoyé aux utilisateurs FiscalTrack.
 */
class AlerteContribuableMail extends Mailable
{
    use Queueable, SerializesModels;

    public $titre;
    public $messageAlerte;
    public $lien;

    /** Initialise l'objet, le message et le lien d'action du courriel. */
    public function __construct($titre, $messageAlerte, $lien)
    {
        $this->titre = $titre;
        $this->messageAlerte = $messageAlerte;
        $this->lien = $lien;
    }

    /** Construit le message mail avec la vue Blade associée. */
    public function build()
    {
        return $this->subject($this->titre)
            ->view('emails.alerte_contribuable');
    }
}
