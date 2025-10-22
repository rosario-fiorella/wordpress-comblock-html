<?php

/**
 * Register all actions and filters for the plugin
 *
 * This class maintains and registers all hooks (actions, filters, shortcodes)
 * as well as activation, deactivation and uninstall callbacks for the plugin.
 * It provides a centralized location to register all hooks that power the plugin.
 *
 * @since 1.0.0
 * @package comblock-html
 * @subpackage comblock-html/includes
 * @author Rosario Fiorella
 */
class Comblock_Html_Loader
{
    /**
     * The array of actions registered with WordPress
     *
     * @since 1.0.0
     * @access protected
     * @var array<int, array{hook: string, component: object, callback: string, priority: int, accepted_args: int}> $actions
     */
    protected array $actions = [];

    /**
     * The array of filters registered with WordPress
     *
     * @since 1.0.0
     * @access protected
     * @var array<int, array{hook: string, component: object, callback: string, priority: int, accepted_args: int}> $filters
     */
    protected array $filters = [];

    /**
     * Add a new action to the collection to be registered with WordPress
     *
     * @since 1.0.0
     * @param string $hook          The name of the WordPress action to be registered
     * @param object $component     A reference to the instance of the object on which the action is defined
     * @param string $callback      The name of the function definition on the $component
     * @param int    $priority      Optional. The priority at which the function should be fired. Default is 10
     * @param int    $accepted_args Optional. The number of arguments that should be passed to the $callback. Default is 1
     */
    public function add_action(string $hook, object $component, string $callback, int $priority = 10, int $accepted_args = 1): void
    {
        $this->actions = $this->add($this->actions, $hook, $component, $callback, $priority, $accepted_args);
    }

    /**
     * Add a new filter to the collection to be registered with WordPress
     *
     * @since 1.0.0
     * @param string $hook          The name of the WordPress filter to be registered
     * @param object $component     A reference to the instance of the object on which the filter is defined
     * @param string $callback      The name of the function definition on the $component
     * @param int    $priority      Optional. The priority at which the function should be fired. Default is 10
     * @param int    $accepted_args Optional. The number of arguments that should be passed to the $callback. Default is 1
     */
    public function add_filter(string $hook, object $component, string $callback, int $priority = 10, int $accepted_args = 1): void
    {
        $this->filters = $this->add($this->filters, $hook, $component, $callback, $priority, $accepted_args);
    }

    /**
     * A utility function that is used to register the actions and hooks into a single collection
     *
     * @since 1.0.0
     * @access private
     * @param array  $hooks         The collection of hooks that is being registered
     * @param string $hook          The name of the WordPress filter to be registered
     * @param object $component     A reference to the instance of the object on which the filter is defined
     * @param string $callback      The name of the function definition on the $component
     * @param int    $priority      The priority at which the function should be fired
     * @param int    $accepted_args The number of arguments that should be passed to the $callback
     * @return array The collection of actions and filters registered with WordPress
     * @throws InvalidArgumentException If any of the required parameters are empty or invalid
     */
    private function add(array $hooks, string $hook, object $component, string $callback, int $priority, int $accepted_args): array
    {
        if (empty($hook) || empty($callback) || !is_object($component)) {
            throw new InvalidArgumentException(__('Invalid parameters provided for adding a hook.', 'comblock-html'));
        }

        $hooks[] = [
            'hook' => $hook,
            'component' => $component,
            'callback' => $callback,
            'priority' => $priority,
            'accepted_args' => $accepted_args
        ];

        return $hooks;
    }

    /**
     * Register all filters and actions
     *
     * The registration process ensures proper hook registration with the WordPress system
     * for filters and actions.
     *
     * @since 1.0.0
     */
    public function run(): void
    {
        foreach ($this->filters as $hook) {
            add_filter($hook['hook'], [$hook['component'], $hook['callback']], $hook['priority'], $hook['accepted_args']);
        }

        foreach ($this->actions as $hook) {
            add_action($hook['hook'], [$hook['component'], $hook['callback']], $hook['priority'], $hook['accepted_args']);
        }
    }
}
