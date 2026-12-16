<?php
/**
 * Uninstall handler for the Comblock HTML plugin.
 *
 * Fired when the plugin is uninstalled to clean up plugin data.
 *
 * @package    Comblock_Html
 * @subpackage Comblock_Html/Uninstall
 * @since      1.0.0
 */

declare(strict_types=1);

// If uninstall is not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
