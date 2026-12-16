<?php
/**
 * Register all actions and filters for the plugin.
 *
 * This class maintains and registers all hooks (actions and filters)
 * for the plugin. It provides a centralized location to register all
 * hooks that power the plugin.
 *
 * @package    Comblock_Html
 * @subpackage Comblock_Html/Includes
 * @author     Rosario Fiorella
 * @since      1.0.0
 */

declare(strict_types=1);

/**
 * Class Comblock_Html_Loader.
 *
 * Orchestrates and registers plugin actions and filters with WordPress.
 *
 * @since 1.0.0
 */
class Comblock_Html_Loader {

	/**
	 * The array of actions registered with WordPress.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    array<int, array{accepted_args: int, callback: string, component: object, hook: string, priority: int}> $actions
	 */
	protected array $actions = [];

	/**
	 * The array of filters registered with WordPress.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    array<int, array{accepted_args: int, callback: string, component: object, hook: string, priority: int}> $filters
	 */
	protected array $filters = [];

	/**
	 * Add a new action to the collection to be registered with WordPress.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $hook          The name of the WordPress action to be registered.
	 * @param  object $component     A reference to the instance of the object on which the action is defined.
	 * @param  string $callback      The name of the function definition on the $component.
	 * @param  int    $priority      Optional. The priority at which the function should be fired. Default 10.
	 * @param  int    $accepted_args Optional. The number of arguments that should be passed to the $callback. Default 1.
	 * @return void
	 */
	public function add_action( string $hook, object $component, string $callback, int $priority = 10, int $accepted_args = 1 ): void {
		$this->actions = $this->add( $this->actions, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Add a new filter to the collection to be registered with WordPress.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $hook          The name of the WordPress filter to be registered.
	 * @param  object $component     A reference to the instance of the object on which the filter is defined.
	 * @param  string $callback      The name of the function definition on the $component.
	 * @param  int    $priority      Optional. The priority at which the function should be fired. Default 10.
	 * @param  int    $accepted_args Optional. The number of arguments that should be passed to the $callback. Default 1.
	 * @return void
	 */
	public function add_filter( string $hook, object $component, string $callback, int $priority = 10, int $accepted_args = 1 ): void {
		$this->filters = $this->add( $this->filters, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Register all filters and actions with WordPress.
	 *
	 * The registration process ensures proper hook registration with the WordPress system
	 * for filters and actions.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function run(): void {
		foreach ( $this->filters as $hook ) {
			add_filter( $hook['hook'], [ $hook['component'], $hook['callback'] ], $hook['priority'], $hook['accepted_args'] );
		}

		foreach ( $this->actions as $hook ) {
			add_action( $hook['hook'], [ $hook['component'], $hook['callback'] ], $hook['priority'], $hook['accepted_args'] );
		}
	}

	/**
	 * A utility function that is used to register the actions and filters into a single collection.
	 *
	 * @since  1.0.0
	 * @access private
	 * @param  array<int, array{accepted_args: int, callback: string, component: object, hook: string, priority: int}> $hooks         The collection of hooks that is being registered.
	 * @param  string                                                                                                 $hook          The name of the WordPress hook to be registered.
	 * @param  object                                                                                                 $component     A reference to the instance of the object on which the hook is defined.
	 * @param  string                                                                                                 $callback      The name of the function definition on the $component.
	 * @param  int                                                                                                    $priority      The priority at which the function should be fired.
	 * @param  int                                                                                                    $accepted_args The number of arguments that should be passed to the $callback.
	 * @return array<int, array{accepted_args: int, callback: string, component: object, hook: string, priority: int}> The collection of actions and filters registered with WordPress.
	 * @throws InvalidArgumentException If any of the required parameters are empty.
	 */
	private function add( array $hooks, string $hook, object $component, string $callback, int $priority, int $accepted_args ): array {
		if ( empty( $hook ) || empty( $callback ) ) {
			throw new InvalidArgumentException( esc_html__( 'Invalid parameters provided for adding a hook.', 'comblock-html' ) );
		}

		$hooks[] = [
			'accepted_args' => $accepted_args,
			'callback'      => $callback,
			'component'     => $component,
			'hook'          => $hook,
			'priority'      => $priority,
		];

		return $hooks;
	}
}
