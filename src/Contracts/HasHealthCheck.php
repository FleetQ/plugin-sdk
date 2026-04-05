<?php

namespace FleetQ\PluginSdk\Contracts;

use FleetQ\PluginSdk\DTOs\PluginHealth;

/**
 * Optional interface for FleetPlugin implementations that expose a health check.
 *
 * The result is displayed on the /health page.
 */
interface HasHealthCheck
{
    /**
     * Run the plugin's health check and return the result.
     */
    public function check(): PluginHealth;
}
