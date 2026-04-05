<?php

namespace FleetQ\PluginSdk\Payments;

/**
 * Contract for website payment processing drivers.
 *
 * Each driver handles a specific payment provider (Stripe, Paddle, PayPal, etc.)
 * using the website owner's own credentials — money flows to their account,
 * not to the FleetQ platform.
 *
 * Built-in drivers (in fleetq/website-plugin-ecommerce):
 *   - StripeWebsitePaymentDriver  — Stripe Checkout redirect flow
 *   - PaddleWebsitePaymentDriver  — Paddle Checkout (includes PayPal, Apple Pay, etc.)
 *
 * Usage in EcommercePluginServiceProvider:
 *   $this->app->bind(WebsitePaymentDriver::class, fn () =>
 *       DriverFactory::make(config('fleet.ecommerce.payment_driver'))
 *   );
 */
interface WebsitePaymentDriver
{
    /**
     * Driver identifier (e.g. 'stripe', 'paddle', 'paypal').
     */
    public function getDriverName(): string;

    /**
     * Human-readable name shown in settings UI (e.g. 'Stripe Checkout').
     */
    public function getDisplayName(): string;

    /**
     * Whether this driver is fully configured and ready to process payments.
     */
    public function isConfigured(): bool;

    /**
     * Create a checkout session for the given line items.
     *
     * @param  array<int, array{name: string, price: int, currency: string, quantity: int, image?: string}>  $lineItems
     * @param  array{success_url: string, cancel_url: string, metadata?: array<string, string>}  $options
     */
    public function createCheckoutSession(array $lineItems, array $options): CheckoutResult;

    /**
     * The publishable/client-side key to embed in the static site's JavaScript.
     * Returns null if not applicable for this driver.
     */
    public function getPublishableKey(): ?string;
}
