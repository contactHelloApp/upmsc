<?php

namespace App\Mail;

use App\Models\Inscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InscriptionStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $inscription;

    public function __construct(Inscription $inscription)
    {
        $this->inscription = $inscription;
    }

    public function build()
    {
        $subject = $this->inscription->statut === 'acceptee'
            ? 'Félicitations ! Votre candidature a été acceptée'
            : 'Réponse à votre candidature à l\'UPMSC';

        $view = $this->inscription->statut === 'acceptee'
            ? 'emails.inscription.acceptee'
            : 'emails.inscription.refusee';

        return $this->subject($subject)
                   ->view($view);
    }
}
