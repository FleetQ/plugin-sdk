# FleetQ Plugin SDK

Contracts, DTOs, and payment driver interfaces for building FleetQ plugins.

## Installation

```bash
composer require fleetq/plugin-sdk
```

## Contracts

| Interface | Purpose |
|-----------|---------|
| `FleetPlugin` | Core plugin interface — required by all plugins |
| `WebsiteBlockProvider` | Contribute GrapesJS blocks to the Website Builder |
| `PanelExtension` | Add navigation items, pages, dashboard widgets |
| `HasPluginSettings` | Expose a Livewire settings component |
| `HasHealthCheck` | Expose a health check on the `/health` page |

## Payment Drivers

The `WebsitePaymentDriver` interface and `CheckoutResult` DTO enable plugins to support multiple payment providers (Stripe, Paddle, PayPal, etc.) for websites built on FleetQ.

Built-in drivers are provided by [`fleetq/website-plugin-ecommerce`](https://github.com/FleetQ/website-plugin-ecommerce).

## Creating a Plugin

```php
use FleetQ\PluginSdk\Contracts\FleetPlugin;
use FleetQ\PluginSdk\Contracts\WebsiteBlockProvider;

class MyPlugin implements FleetPlugin, WebsiteBlockProvider
{
    public function getId(): string { return 'my-plugin'; }
    public function getName(): string { return 'My Plugin'; }
    public function getVersion(): string { return '1.0.0'; }
    public function register(): void {}
    public function boot(): void {}

    public function getBlocks(): array
    {
        return [
            'my-hero' => [
                'label'    => 'Hero Section',
                'category' => 'My Plugin',
                'content'  => '<section>...</section>',
            ],
        ];
    }

    public function getEditorScripts(): array { return []; }
    public function getEditorStyles(): array { return []; }
}
```

Declare the service provider in `composer.json` for auto-discovery:

```json
{
    "extra": {
        "laravel": { "providers": ["MyVendor\\MyPlugin\\MyPluginServiceProvider"] },
        "fleet":   { "plugin": "my-plugin", "name": "My Plugin", "min-version": "1.3.0" }
    }
}
```

## License

MIT
