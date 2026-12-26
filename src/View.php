<?php
/**
 * Renders an array of Dom nodes into an HTML string.
 *
 * @package Comblock\Html
 * @since   1.0.0
 */

declare(strict_types=1);

namespace Comblock\Html;

use DOMDocument;

/**
 * Class View.
 *
 * Handles DOMDocument serialization, error suppression, and optional HTML sanitization.
 *
 * @since 1.0.0
 */
class View {

	/**
	 * The DOMDocument used during rendering.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    DOMDocument $dom
	 */
	public private(set) DOMDocument $dom;

	/**
	 * Initialize the view renderer with a fresh DOMDocument instance.
	 *
	 * @since  1.0.0
	 * @access public
	 */
	public function __construct() {
		$this->dom = new DOMDocument();
	}

	/**
	 * Render a tree of Dom nodes into an HTML markup string.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  Dom[]                              $scheme       Array of Dom nodes to render.
	 * @param  array<string, array<string, bool>> $allowed_html Optional. Allowed HTML tags and attributes for wp_kses(). Default empty array.
	 * @return string The rendered HTML markup.
	 */
	public function render( array $scheme, array $allowed_html = [] ): string {
		$previous_errors = libxml_use_internal_errors( true );

		try {
			$this->dom = new DOMDocument();
			$processor = new Process( $this->dom );

			$processor->run( $scheme );

			$html = $this->dom->saveHTML();

			if ( false === $html ) {
				return '';
			}

			return ! empty( $allowed_html ) ? wp_kses( $html, $allowed_html ) : $html;
		} finally {
			libxml_clear_errors();
			libxml_use_internal_errors( $previous_errors );
		}
	}
}
