<?php
/**
 * Trait for handling HTML content in a secure way.
 *
 * @package    Comblock\Html
 * @subpackage Comblock\Html\Traits
 * @since      1.0.0
 */

declare(strict_types=1);

namespace Comblock\Html\Traits;

/**
 * Trait ContentTrait.
 *
 * Provides fluent methods to escape and sanitize different types of HTML content.
 *
 * @since 1.0.0
 */
trait ContentTrait {

	/**
	 * Holds the escaped content value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    string
	 */
	public private(set) string $value = '';

	/**
	 * Set escaped text content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $text The text to be escaped and set.
	 * @return self For method chaining.
	 */
	public function text( string $text ): self {
		$this->value = esc_html( $text );

		return $this;
	}

	/**
	 * Set escaped textarea content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $textarea The textarea content to be escaped and set.
	 * @return self For method chaining.
	 */
	public function textarea( string $textarea ): self {
		$this->value = esc_textarea( $textarea );

		return $this;
	}

	/**
	 * Set sanitized HTML content using WordPress allowed post tags.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $html The HTML content to be sanitized and set.
	 * @return self For method chaining.
	 */
	public function html( string $html ): self {
		$this->value = wp_kses_post( $html );

		return $this;
	}

	/**
	 * Set sanitized and escaped URL content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $url The URL to be sanitized, escaped, and set.
	 * @return self For method chaining.
	 */
	public function url( string $url ): self {
		$this->value = esc_url( $url );

		return $this;
	}

	/**
	 * Get the current content value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string The current content value.
	 */
	public function get_value(): string {
		return $this->value;
	}

	/**
	 * Clear the current content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self For method chaining.
	 */
	public function clear(): self {
		$this->value = '';

		return $this;
	}
}
