<?php

namespace App\Console\Commands;

use App\Mail\AlerteContribuableMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTestEmail extends Command
{
    protected $signature = 'fiscaltrack:mail-test {recipient}';

    protected $description = 'Envoie un e-mail de test avec la configuration SMTP actuelle';

    public function handle()
    {
        $recipient = $this->argument('recipient');
        if (! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $this->error('L’adresse destinataire n’est pas valide.');

            return 1;
        }

        Mail::to($recipient)->send(new AlerteContribuableMail(
            'FiscalTrack — Test SMTP',
            'Cet e-mail confirme que la configuration SMTP de FiscalTrack fonctionne.',
            url('/login')
        ));

        $this->info('E-mail transmis au transport configuré. Vérifiez la boîte de réception et les courriers indésirables.');

        return 0;
    }
}
