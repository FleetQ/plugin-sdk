<?php

namespace FleetQ\PluginSdk\DTOs;

readonly class NavigationItem
{
    public function __construct(
        public string $label,
        public string $route,
        public string $icon,
        public string $group = 'main',
        public int $order = 100,
        public ?string $permission = null,
        public ?string $badge = null,
    ) {}
}
