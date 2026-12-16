<?php
/**
 * The core plugin class.
 *
 * This is the main class that coordinates all functionality of the plugin.
 * It handles the registration of hooks and filters, loading dependencies,
 * internationalization, and admin-specific hooks.
 *
 * @package    Comblock_Html
 * @subpackage Comblock_Html/Includes
 * @author     Rosario Fiorella
 * @since      1.0.0
 */

declare(strict_types=1);

/**
 * Class Comblock_Html.
 *
 * Orchestrates plugin dependencies, internationalization, and hook execution.
 *
 * @since 1.0.0
 */
class Comblock_Html {

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    string The string used to uniquely identify this plugin.
	 */
	public const string DOMAIN = 'comblock-html';

	/**
	 * The current version of the plugin.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    string The current version of the plugin.
	 */
	public const string VERSION = '1.0.0';

	/**
	 * The loader that is responsible for maintaining and registering all hooks.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    Comblock_Html_Loader Maintains and registers all hooks for the plugin.
	 */
	protected Comblock_Html_Loader $loader;

	/**
	 * Initialize the plugin core functionality.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area
	 * and the public-facing side of the site.
	 *
	 * @since  1.0.0
	 * @access public
	 */
	public function __construct() {
		$this->load_dependencies();
		$this->set_locale();
	}

	/**
	 * Run the loader to execute all the hooks with WordPress.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function run(): void {
		$this->loader->run();
	}

	/**
	 * Retrieve the reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return Comblock_Html_Loader Orchestrates the hooks of the plugin.
	 */
	public function get_loader(): Comblock_Html_Loader {
		return $this->loader;
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 * - Comblock_Html_Loader. Orchestrates the hooks of the plugin.
	 * - Comblock_Html_i18n. Defines internationalization functionality.
	 * - Various traits for HTML manipulation.
	 * - DOM manipulation classes.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function load_dependencies(): void {
		$plugin_dir_path = plugin_dir_path( __DIR__ );

		require_once $plugin_dir_path . 'includes/class-comblock-html-loader.php';
		require_once $plugin_dir_path . 'includes/class-comblock-html-i18n.php';
		require_once $plugin_dir_path . 'includes/trait-comblock-html-attributes.php';
		require_once $plugin_dir_path . 'includes/trait-comblock-html-children.php';
		require_once $plugin_dir_path . 'includes/trait-comblock-html-content.php';
		require_once $plugin_dir_path . 'includes/class-comblock-html-dom.php';
		require_once $plugin_dir_path . 'includes/class-comblock-html-document.php';
		require_once $plugin_dir_path . 'includes/class-comblock-html-helper.php';

		$this->loader = new Comblock_Html_Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Comblock_Html_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function set_locale(): void {
		$i18n = new Comblock_Html_i18n();

		$this->loader->add_action( 'plugins_loaded', $i18n, 'load_plugin_textdomain' );
	}
}
