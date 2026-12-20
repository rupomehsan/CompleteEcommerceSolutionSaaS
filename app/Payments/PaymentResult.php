<?php

namespace App\Payments;

/** What a gateway says about one payment, after server-side validation. */
final class PaymentResult
{
    public function __construct(
        public readonly bool $successful,
        public readonly ?string $reference,        // our invoice_number (tran_id)
        public readonly float $amount,
        public readonly string $currency,
        public readonly ?string $transactionId,    // gateway's id (val_id / bank_tran_id)
        public readonly array $raw = [],
        public readonly ?string $reason = null,
    ) {
    }

    public static function failed(string $reason, array $raw = [], ?string $reference = null): self
    {
        return new self(false, $reference, 0, 'BDT', null, $raw, $reason);
    }
}
