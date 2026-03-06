<?php

namespace App\Mail;

use App\Models\Lamaran;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StatusLamaranUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Lamaran $lamaran;

    public function __construct(Lamaran $lamaran)
    {
        $this->lamaran = $lamaran;
    }

    public function build()
    {
        return $this->subject('Update Status Lamaran Anda')
            ->view('emails.status-lamaran-updated');
    }
}