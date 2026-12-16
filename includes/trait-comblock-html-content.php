<?php
/**
 * Trait for handling HTML content in a secure way.
 *
 * @package    Comblock_Html
 * @subpackage Comblock_Html/Includes
 * @author     Rosario Fiorella
 * @since      1.0.0
 */

declare(strict_types=1);

/**
 * Trait Comblock_Html_Content.
 *
 * Provides fluent methods to sanitize and escape different types of HTML content.
 *
 * @since 1.0.0
 */
trait Comblock_Html_Content {

	/**
	 * Holds the content value.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string
	 */
	protected string $value = '';

	/**
	 * Set escaped text content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $text The text to be escaped and set.
	 * @return self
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
	 * @return self
	 */
	public function textarea( string $textarea ): self {
		$this->value = esc_textarea( $textarea );
		return $this;
	}

	/**
	 * Set sanitized HTML content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $html The HTML content to be sanitized and set.
	 * @return self
	 */
	public function html( string $html ): self {
		$this->value = wp_kses_post( $html );
		return $this;
	}

	/**
	 * Set escaped URL content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $url The URL to be escaped and set.
	 * @return self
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
	 * @return self
	 */
	public function clear(): self {
		$this->value = '';
		return $this;
	}
}

