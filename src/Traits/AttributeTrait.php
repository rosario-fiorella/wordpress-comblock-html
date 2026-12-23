<?php
/**
 * Trait for managing HTML element attributes.
 *
 * This trait provides methods for handling HTML attributes in a secure way,
 * with proper escaping and validation. It includes methods for common HTML
 * attributes and general attribute manipulation.
 *
 * @package    Comblock\Html
 * @subpackage Comblock\Html\Traits
 * @since      1.0.0
 */

declare(strict_types=1);

namespace Comblock\Html\Traits;

/**
 * Trait AttributeTrait.
 *
 * Provides fluent methods to manage and escape HTML element attributes.
 *
 * @since 1.0.0
 */
trait AttributeTrait {

	/**
	 * Array of HTML attributes.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    array<string, string> $attributes
	 */
	protected array $attributes = [];

	/**
	 * Set an HTML attribute.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $name   The attribute name.
	 * @param  string $value  The attribute value.
	 * @param  bool   $escape Optional. Whether to escape the value. Default true.
	 * @return self For method chaining.
	 */
	public function attr( string $name, string $value, bool $escape = true ): self {
		$this->attributes[ esc_attr( $name ) ] = $escape ? esc_attr( $value ) : $value;

		return $this;
	}

	/**
	 * Concatenate a value to an existing attribute.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $name   The attribute name.
	 * @param  string $value  The value to concatenate.
	 * @param  bool   $escape Optional. Whether to escape the value. Default true.
	 * @return self For method chaining.
	 */
	public function concat( string $name, string $value, bool $escape = true ): self {
		$name = esc_attr( $name );

		$this->attributes[ $name ] = ( $this->attributes[ $name ] ?? '' ) . ( $escape ? esc_attr( $value ) : $value );

		return $this;
	}

	/**
	 * Get all attributes.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return array<string, string> Array of attributes with their values.
	 */
	public function get_attributes(): array {
		return $this->attributes;
	}

	/**
	 * Get a specific attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $name The attribute name.
	 * @return string|null The attribute value, or null if not set.
	 */
	public function get_attribute( string $name ): ?string {
		return $this->attributes[ esc_attr( $name ) ] ?? null;
	}

	/**
	 * Check if an attribute exists.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $name The attribute name.
	 * @return bool True if the attribute exists, false otherwise.
	 */
	public function has_attribute( string $name ): bool {
		return isset( $this->attributes[ esc_attr( $name ) ] );
	}

	/**
	 * Remove an attribute.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $name The attribute name to remove.
	 * @return self For method chaining.
	 */
	public function remove_attribute( string $name ): self {
		unset( $this->attributes[ esc_attr( $name ) ] );

		return $this;
	}

	/**
	 * Clear all attributes.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self For method chaining.
	 */
	public function clear_attributes(): self {
		$this->attributes = [];

		return $this;
	}

	/**
	 * Set form action URL.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $action The form action URL.
	 * @return self For method chaining.
	 */
	public function action( string $action ): self {
		return $this->attr( __FUNCTION__, esc_url( $action ), false );
	}

	/**
	 * Set alt attribute text.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $alt The alternative text.
	 * @return self For method chaining.
	 */
	public function alt( string $alt ): self {
		return $this->attr( __FUNCTION__, $alt );
	}

	/**
	 * Add CSS classes.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $css Space-separated list of CSS classes.
	 * @return self For method chaining.
	 */
	public function css( string $css ): self {
		return $this->concat( 'class', ' ' . $css );
	}

	/**
	 * Set for attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $for_id The target element ID.
	 * @return self For method chaining.
	 */
	public function for( string $for_id ): self {
		return $this->attr( __FUNCTION__, $for_id );
	}

	/**
	 * Set height attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  int $height The element height in pixels.
	 * @return self For method chaining.
	 */
	public function height( int $height ): self {
		return $this->attr( __FUNCTION__, (string) $height );
	}

	/**
	 * Set href URL attribute.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $href The destination URL.
	 * @return self For method chaining.
	 */
	public function href( string $href ): self {
		return $this->attr( __FUNCTION__, esc_url( $href ), false );
	}

	/**
	 * Set ID attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $id The element ID.
	 * @return self For method chaining.
	 */
	public function id( string $id ): self {
		return $this->attr( __FUNCTION__, $id );
	}

	/**
	 * Set lang attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $lang The language code.
	 * @return self For method chaining.
	 */
	public function lang( string $lang ): self {
		return $this->attr( __FUNCTION__, $lang );
	}

	/**
	 * Set name attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $name The element name.
	 * @return self For method chaining.
	 */
	public function name( string $name ): self {
		return $this->attr( __FUNCTION__, $name );
	}

	/**
	 * Set onclick JavaScript handler.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $js The JavaScript code to execute on click.
	 * @return self For method chaining.
	 */
	public function onclick( string $js ): self {
		return $this->attr( __FUNCTION__, esc_js( $js ), false );
	}

	/**
	 * Set placeholder attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $placeholder The placeholder text.
	 * @return self For method chaining.
	 */
	public function placeholder( string $placeholder ): self {
		return $this->attr( __FUNCTION__, $placeholder );
	}

	/**
	 * Set src URL attribute.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $src The source URL.
	 * @return self For method chaining.
	 */
	public function src( string $src ): self {
		return $this->attr( __FUNCTION__, esc_url( $src ), false );
	}

	/**
	 * Append an inline CSS property and value to the style attribute.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $property The CSS property name.
	 * @param  string $value    The CSS property value.
	 * @return self For method chaining.
	 */
	public function style( string $property, string $value ): self {
		return $this->concat( __FUNCTION__, sprintf( '%s:%s;', esc_attr( $property ), esc_attr( $value ) ), false );
	}

	/**
	 * Set target attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $target The target browsing context.
	 * @return self For method chaining.
	 */
	public function target( string $target ): self {
		return $this->attr( __FUNCTION__, $target );
	}

	/**
	 * Set title attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $title The title text.
	 * @return self For method chaining.
	 */
	public function title( string $title ): self {
		return $this->attr( __FUNCTION__, $title );
	}

	/**
	 * Set type attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $type The element type.
	 * @return self For method chaining.
	 */
	public function type( string $type ): self {
		return $this->attr( __FUNCTION__, $type );
	}

	/**
	 * Set value attribute.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $value The element value.
	 * @return self For method chaining.
	 */
	public function value( string $value ): self {
		return $this->attr( __FUNCTION__, $value );
	}

	/**
	 * Set width attribute value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  int $width The element width in pixels.
	 * @return self For method chaining.
	 */
	public function width( int $width ): self {
		return $this->attr( __FUNCTION__, (string) $width );
	}
}
