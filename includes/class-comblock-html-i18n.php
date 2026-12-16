<?php
/**
 * Handles internationalization functionality for the plugin.
 *
 * @package    Comblock_Html
 * @subpackage Comblock_Html/Includes
 * @author     Rosario Fiorella
 * @since      1.0.0
 */

declare(strict_types=1);

/**
 * Class Comblock_Html_i18n.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since 1.0.0
 */
class Comblock_Html_i18n {

	/**
	 * Load the plugin's translated strings for the current locale.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function load_plugin_textdomain(): void {
		// Path to the languages directory inside the plugin folder.
		$path_languages = dirname( plugin_basename( __FILE__ ), 2 ) . '/languages/';

		// Load the plugin's textdomain for translation.
		load_plugin_textdomain( Comblock_Html::DOMAIN, false, $path_languages );
	}
}
