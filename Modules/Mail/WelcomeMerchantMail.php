<?php

namespace Modules\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

class WelcomeMerchantMail extends Mailable
{
    use Queueable;

    public function __construct(public Tenant $tenant)
    {
    }

    public function build()
    {
        return $this->subject('আপনার শপ তৈরি হয়েছে: ' . $this->tenant->name)
            ->view('emails.saas.welcome', [
                'tenant'   => $this->tenant,
                'shopUrl'  => tenant_url($this->tenant, '/'),
                'adminUrl' => tenant_url($this->tenant, '/login'),
            ]);
    }
}
