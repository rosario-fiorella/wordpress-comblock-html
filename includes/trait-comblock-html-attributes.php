<?php

/**
 * Trait for managing HTML element attributes
 * 
 * This trait provides methods for handling HTML attributes in a secure way,
 * with proper escaping and validation. It includes methods for common HTML
 * attributes and general attribute manipulation.
 * 
 * @since 1.0.0
 * @package comblock-html
 * @subpackage comblock-html/includes
 * @author Rosario Fiorella
 */
trait Comblock_Html_Attribute
{
    /**
     * @since 1.0.0
     * @access protected
     * @var array<string, string> $attributes
     */
    protected array $attributes = [];

    /**
     * Get all attributes
     * 
     * @since 1.0.0
     * @return array<string, string> Array of attributes with their values
     */
    public function get_attributes(): array
    {
        return $this->attributes;
    }

    /**
     * Get a specific attribute value
     * 
     * @since 1.0.0
     * @param string $name The attribute name
     * @return string|null The attribute value or null if not set
     */
    public function get_attribute(string $name): ?string
    {
        return $this->attributes[esc_attr($name)] ?? null;
    }

    /**
     * Check if an attribute exists
     * 
     * @since 1.0.0
     * @param string $name The attribute name
     * @return bool True if the attribute exists
     */
    public function has_attribute(string $name): bool
    {
        return isset($this->attributes[esc_attr($name)]);
    }

    /**
     * Set an HTML attribute
     * 
     * @since 1.0.0
     * @param string $name The attribute name
     * @param string $value The attribute value
     * @param bool $escape Whether to escape the value (default: true)
     * @return self For method chaining
     */
    public function attr(string $name, string $value, bool $escape = true): self
    {
        $this->attributes[esc_attr($name)] = $escape ? esc_attr($value) : $value;
        return $this;
    }

    /**
     * Remove an attribute
     * 
     * @since 1.0.0
     * @param string $name The attribute name to remove
     * @return self For method chaining
     */
    public function remove_attribute(string $name): self
    {
        unset($this->attributes[esc_attr($name)]);
        return $this;
    }

    /**
     * Clear all attributes
     * 
     * @since 1.0.0
     * @return self For method chaining
     */
    public function clear_attributes(): self
    {
        $this->attributes = [];
        return $this;
    }

    /**
     * Concatenate a value to an existing attribute
     * 
     * @since 1.0.0
     * @param string $name The attribute name
     * @param string $value The value to concatenate
     * @param bool $escape Whether to escape the value (default: true)
     * @return self For method chaining
     */
    public function concat(string $name, string $value, bool $escape = true): self
    {
        $name = esc_attr($name);

        $this->attributes[$name] = ($this->attributes[$name] ?? '') . ($escape ? esc_attr($value) : $value);
        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $id
     * @return self
     */
    public function id(string $id): self
    {
        $this->attr(__FUNCTION__, $id);

        return $this;
    }

    /**
     * Add CSS classes
     * 
     * @since 1.0.0
     * @param string $css Space-separated list of CSS classes
     * @return self For method chaining
     */
    public function css(string $css): self
    {
        return $this->concat('class', ' ' . $css);
    }

    /**
     * Set form action URL
     * 
     * @since 1.0.0
     * @param string $action The form action URL
     * @return self For method chaining
     */
    public function action(string $action): self
    {
        return $this->attr(__FUNCTION__, esc_url($action), false);
    }

    /**
     * @since 1.0.0
     * @param string $src
     * @return self
     */
    public function src(string $src): self
    {
        $this->attr(__FUNCTION__, esc_url($src), false);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $href
     * @return self
     */
    public function href(string $href): self
    {
        $this->attr(__FUNCTION__, esc_url($href), false);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $target
     * @return self
     */
    public function target(string $target): self
    {
        $this->attr(__FUNCTION__, $target);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $name
     * @return self
     */
    public function name(string $name): self
    {
        $this->attr(__FUNCTION__, $name);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $js
     * @return self
     */
    public function onclick(string $js): self
    {
        $this->attr(__FUNCTION__, esc_js($js), false);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $value
     * @return self
     */
    public function value(string $value): self
    {
        $this->attr(__FUNCTION__, $value);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $type
     * @return self
     */
    public function type(string $type): self
    {
        $this->attr(__FUNCTION__, $type);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $placeholder
     * @return self
     */
    public function placeholder(string $placeholder): self
    {
        $this->attr(__FUNCTION__, $placeholder);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $for
     * @return self
     */
    public function for(string $for): self
    {
        $this->attr(__FUNCTION__, $for);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param int $width
     * @return self
     */
    public function width(int $width): self
    {
        $this->attr(__FUNCTION__, "$width");

        return $this;
    }

    /**
     * @since 1.0.0
     * @param int $height
     * @return self
     */
    public function height(int $height): self
    {
        $this->attr(__FUNCTION__, "$height");

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $alt
     * @return self
     */
    public function alt(string $alt): self
    {
        $this->attr(__FUNCTION__, $alt);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $property
     * @param string $value
     * @return self
     */
    public function style(string $property, string $value): self
    {
        $this->concat(__FUNCTION__, sprintf('%s:%s;', esc_attr($property), esc_attr($value)), false);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $lang
     * @return self
     */
    public function lang(string $lang): self
    {
        $this->attr(__FUNCTION__, $lang);

        return $this;
    }

    /**
     * @since 1.0.0
     * @param string $title
     * @return self
     */
    public function title(string $title): self
    {
        $this->attr(__FUNCTION__, $title);

        return $this;
    }
}
