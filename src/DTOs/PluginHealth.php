<?php

namespace FleetQ\PluginSdk\DTOs;

readonly class PluginHealth
{
    public function __construct(
        public bool $healthy,
        public string $status,
        public ?string $message = null,
    ) {}

    public static function ok(string $status = 'ok'): self
    {
        return new self(healthy: true, status: $status);
    }

    public static function warning(string $message, string $status = 'warning'): self
    {
        return new self(healthy: true, status: $status, message: $message);
    }

    public static function error(string $message, string $status = 'error'): self
    {
        return new self(healthy: false, status: $status, message: $message);
    }
}
