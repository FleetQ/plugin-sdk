<?php

namespace FleetQ\PluginSdk\Contracts;

/**
 * Optional interface for FleetPlugin implementations that have configurable settings.
 *
 * The settings component is rendered in GlobalSettingsPage under a "Plugins" tab.
 */
interface HasPluginSettings
{
    /**
     * Fully-qualified Livewire component class that renders this plugin's settings.
     *
     * @return class-string
     */
    public function settingsComponent(): string;
}
