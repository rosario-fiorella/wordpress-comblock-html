<?php

/**
 * Handles internationalization functionality for the plugin.
 *
 * @since 1.0.0
 * @package comblock-html
 * @subpackage comblock-html/includes
 * @author Rosario Fiorella
 */
class Comblock_Html_i18n
{
    /**
     * Loads the plugin's translated strings for the current locale.
     *
     * @since 1.0.0
     * @return void
     */
    public function load_plugin_textdomain(): void
    {
        // Path to the languages directory inside the plugin folder
        $path_languages = dirname(dirname(plugin_basename(__FILE__))) . '/languages/';

        // Load the plugin's textdomain for translation
        load_plugin_textdomain(Comblock_Html::DOMAIN, false, $path_languages);
    }
}
