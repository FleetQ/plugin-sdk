<?php

namespace FleetQ\PluginSdk\Payments;

readonly class CheckoutResult
{
    public function __construct(
        /** The URL to redirect the customer to for payment. */
        public string $checkoutUrl,

        /** Driver-specific session ID for later webhook reconciliation. */
        public string $sessionId,

        /** The driver that created this session. */
        public string $driver,
    ) {}
}
