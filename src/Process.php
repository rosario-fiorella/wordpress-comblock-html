<?php
/**
 * Builds DOMDocument elements recursively from Dom node trees.
 *
 * @package Comblock\Html
 * @since   1.0.0
 */

declare(strict_types=1);

namespace Comblock\Html;

use DOMDocument;
use DOMElement;

/**
 * Class Process.
 *
 * Converts a tree of Dom objects into native DOMElement nodes.
 *
 * @since 1.0.0
 */
class Process {

	/**
	 * Initialize the processor with the target DOMDocument instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  DOMDocument $dom The target DOMDocument instance.
	 */
	public function __construct(
		protected DOMDocument $dom
	) {}

	/**
	 * Recursively build DOM nodes from the Dom node structure.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  Dom[]           $scheme Optional. Array of nodes to process. Default empty array.
	 * @param  DOMElement|null $parent Optional. The parent DOM node where children will be appended. If null, appends to the root. Default null.
	 * @return void
	 */
	public function run( array $scheme = [], ?DOMElement $parent = null ): void {
		foreach ( $scheme as $node ) {
			if ( '' === $node->get_tag() ) {
				continue;
			}

			$element = $this->dom->createElement( $node->get_tag() );

			foreach ( $node->get_attributes() as $name => $value ) {
				$element->setAttribute( $name, $value );
			}

			if ( '' !== $node->get_value() ) {
				$element->appendChild( $this->dom->createTextNode( $node->get_value() ) );
			}

			$child = null !== $parent ? $parent->appendChild( $element ) : $this->dom->appendChild( $element );

			if ( $node->has_children() && $child instanceof DOMElement ) {
				$this->run( $node->get_children(), $child );
			}
		}
	}
}
