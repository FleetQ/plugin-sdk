<?php

namespace FleetQ\PluginSdk\Contracts;

/**
 * Optional interface for FleetPlugin implementations that contribute
 * GrapesJS blocks to the Website Builder editor.
 *
 * Any FleetPlugin can additionally implement this interface to register
 * blocks, editor scripts, and styles.
 *
 * Example:
 *
 *   class MyPlugin implements FleetPlugin, WebsiteBlockProvider
 *   {
 *       public function getBlocks(): array
 *       {
 *           return [
 *               'my-hero' => [
 *                   'label'    => 'Hero Section',
 *                   'category' => 'My Plugin',
 *                   'content'  => '<section class="hero">...</section>',
 *               ],
 *           ];
 *       }
 *   }
 */
interface WebsiteBlockProvider
{
    /**
     * Return GrapesJS block definitions keyed by block type slug.
     *
     * Each entry is a GrapesJS block config array:
     *   label       — display name in the block panel
     *   category    — group in the block panel
     *   content     — HTML string or GrapesJS component definition array
     *   attributes  — optional HTML attributes for the block button
     *   media       — optional SVG/HTML icon markup
     *
     * @return array<string, array<string, mixed>>
     */
    public function getBlocks(): array;

    /**
     * Absolute URLs or asset paths to JavaScript files to inject into the editor.
     * Loaded after GrapesJS itself — safe to define custom GrapesJS plugins here.
     *
     * @return list<string>
     */
    public function getEditorScripts(): array;

    /**
     * Absolute URLs or asset paths to CSS files to inject into the editor.
     *
     * @return list<string>
     */
    public function getEditorStyles(): array;
}
