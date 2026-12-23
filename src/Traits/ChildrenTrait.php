<?php
/**
 * Trait for managing HTML element child nodes.
 *
 * This trait provides methods for handling child elements in an HTML structure,
 * allowing for the creation of complex nested HTML elements.
 *
 * @package    Comblock\Html
 * @subpackage Comblock\Html\Traits
 * @since      1.0.0
 */

declare(strict_types=1);

namespace Comblock\Html\Traits;

/**
 * Trait ChildrenTrait.
 *
 * Manages nested child elements for an HTML node.
 *
 * @since 1.0.0
 */
trait ChildrenTrait {

	/**
	 * Array of child nodes.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    self[] $children Array of child elements.
	 */
	public private(set) array $children = [];

	/**
	 * Append a child node to the end of the children list.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  self $node The node to append.
	 * @return self For method chaining.
	 */
	public function append( self $node ): self {
		$this->children[] = $node;

		return $this;
	}

	/**
	 * Get all child nodes.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self[] Array of child elements.
	 */
	public function get_children(): array {
		return $this->children;
	}

	/**
	 * Get a specific child node by its index.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  int $index The 0-based index of the child to retrieve.
	 * @return self|null The child node at the specified index, or null if not found.
	 */
	public function get_child( int $index ): ?self {
		return $this->children[ $index ] ?? null;
	}

	/**
	 * Check if the element has any children.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return bool True if the element has children, false otherwise.
	 */
	public function has_children(): bool {
		return ! empty( $this->children );
	}

	/**
	 * Get the number of children.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return int The number of child elements.
	 */
	public function count_children(): int {
		return count( $this->children );
	}
}
