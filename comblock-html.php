<?php

/**
 * Plugin bootstrap file for Comblock HTML UI.
 *
 * @link              https://github.com/rosario-fiorella/wordpress-comblock-html/
 * @since             1.0.0
 * @package           wordpress-comblock-html
 * @author            Rosario Fiorella
 *
 * @wordpress-plugin
 * Plugin Name:       Comblock HTML UI
 * Plugin URI:        https://github.com/rosario-fiorella/wordpress-comblock-html/
 * Description:       WordPress plugin that provides a service class to generate HTML.
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Author:            Rosario Fiorella
 * Author URI:        https://github.com/rosario-fiorella/
 * Text Domain:       comblock-html
 * Update URI:        /
 * Domain Path:       /languages
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 */

/**
 * Bootstrap file for the Comblock HTML plugin.
 *
 * @package    Comblock_Html
 * @since      1.0.0
 */

declare(strict_types=1);

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

try {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-comblock-html.php';

	$comblock_html = new Comblock_Html();
	$comblock_html->run();
} catch ( Throwable $e ) {
	add_action(
		'admin_notices',
		static function () use ( $e ): void {
			$html = sprintf(
				'<div class="notice notice-error is-dismissible"><p>%s</p></div>',
				esc_html( $e->getMessage() )
			);
			echo wp_kses_post( $html );
		}
	);
}

