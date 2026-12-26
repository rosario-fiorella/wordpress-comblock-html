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
 * Provides fluent methods to store and sanitize different types of HTML content.
 *
 * @since 1.0.0
 */
trait ContentTrait {

	/**
	 * Holds the content value.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    string
	 */
	public private(set) string $value = '';

	/**
	 * Set plain text content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $text The plain text content to set.
	 * @return self For method chaining.
	 */
	public function text( string $text ): self {
		$this->value = $text;

		return $this;
	}

	/**
	 * Set textarea content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $textarea The textarea content to set.
	 * @return self For method chaining.
	 */
	public function textarea( string $textarea ): self {
		$this->value = $textarea;

		return $this;
	}

	/**
	 * Set HTML content with optional allowed HTML tags sanitization.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string                             $html         The HTML content to set.
	 * @param  array<string, array<string, bool>> $allowed_html Optional. Allowed HTML tags and attributes. Default empty array.
	 * @return self For method chaining.
	 */
	public function html( string $html, array $allowed_html = [] ): self {
		$this->value = ! empty( $allowed_html ) ? wp_kses( $html, $allowed_html ) : $html;

		return $this;
	}

	/**
	 * Set sanitized URL content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $url The URL to sanitize and set.
	 * @return self For method chaining.
	 */
	public function url( string $url ): self {
		$this->value = esc_url_raw( $url );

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
