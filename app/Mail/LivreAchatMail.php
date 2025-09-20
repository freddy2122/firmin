<?php

namespace App\Mail;

use App\Models\Livre;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LivreAchatMail extends Mailable
{
    use Queueable, SerializesModels;

    public $livre;

    /**
     * Create a new message instance.
     */
    public function __construct(Livre $livre)
    {
        $this->livre = $livre;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Votre livre : ' . $this->livre->titre)
                    ->view('emails.livre_achat')
                    ->attach(storage_path('app/' . $this->livre->pdf_payant), [
                        'as' => $this->livre->titre . '.pdf',
                        'mime' => 'application/pdf',
                    ]);
    }
}
