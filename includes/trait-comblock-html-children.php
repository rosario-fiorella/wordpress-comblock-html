<?php

/**
 * Trait for managing HTML element children nodes
 * 
 * This trait provides methods for handling child elements in a HTML structure,
 * allowing for creation of complex nested HTML elements.
 * 
 * @since 1.0.0
 * @package comblock-html
 * @subpackage comblock-html/includes
 * @author Rosario Fiorella
 */
trait Comblock_Html_Children
{
    /**
     * Array of child nodes
     * 
     * @since 1.0.0
     * @access protected
     * @var self[] $children Array of child elements
     */
    protected array $children = [];

    /**
     * Append a child node to the end of children list
     * 
     * @since 1.0.0
     * @param self $node The node to append
     * @return self For method chaining
     */
    public function append(self $node): self
    {
        $this->children[] = $node;
        return $this;
    }

    /**
     * Check if the element has any children
     * 
     * @since 1.0.0
     * @return bool True if the element has children, false otherwise
     */
    public function has_children(): bool
    {
        return !empty($this->children);
    }

    /**
     * Get the number of children
     * 
     * @since 1.0.0
     * @return int The number of child elements
     */
    public function count_children(): int
    {
        return count($this->children);
    }

    /**
     * Get all child nodes
     * 
     * @since 1.0.0
     * @return self[] Array of child elements
     */
    public function get_children(): array
    {
        return $this->children;
    }

    /**
     * Get a specific child node by its index
     * 
     * @since 1.0.0
     * @param int $index The index of the child to get (0-based)
     * @return self|null The child node at the specified index or null if not found
     */
    public function get_child(int $index): ?self
    {
        return $this->children[$index] ?? null;
    }
}
