<?php

namespace Modules\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

/**
 * Generic short notice to a merchant (trial ending, payment due, shop
 * suspended, plan limit reached…).
 */
class SaasNoticeMail extends Mailable
{
    use Queueable;

    public function __construct(public string $heading, public string $body, public ?string $actionUrl = null, public ?string $actionText = null)
    {
    }

    public function build()
    {
        return $this->subject($this->heading)->view('emails.saas.notice');
    }
}
