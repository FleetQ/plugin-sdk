<?php

namespace FleetQ\PluginSdk\Contracts;

use FleetQ\PluginSdk\DTOs\NavigationItem;

/**
 * Optional interface for FleetPlugin implementations that extend the admin panel.
 *
 * Implement this to add navigation items, Livewire pages, or dashboard widgets.
 */
interface PanelExtension
{
    /**
     * Navigation items to inject into the sidebar.
     *
     * @return list<NavigationItem>
     */
    public function navigationItems(): array;

    /**
     * Fully-qualified Livewire component class names for pages this plugin provides.
     * These are registered with Livewire automatically.
     *
     * @return list<class-string>
     */
    public function pages(): array;

    /**
     * Fully-qualified Livewire component class names for dashboard widgets.
     *
     * @return list<class-string>
     */
    public function dashboardWidgets(): array;
}
