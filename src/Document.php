<?php
/**
 * Manages the construction of the HTML document using Dom objects.
 *
 * @package Comblock\Html
 * @since   1.0.0
 */

declare(strict_types=1);

namespace Comblock\Html;

use ArrayObject;
use DOMDocument;

/**
 * Class Document.
 *
 * Collects Dom node trees and delegates HTML rendering to View.
 *
 * @since 1.0.0
 */
class Document {

	/**
	 * The DOMDocument representing the rendered HTML document.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    DOMDocument $dom
	 */
	public private(set) DOMDocument $dom;

	/**
	 * Collection of Dom nodes to be inserted into the document.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    ArrayObject<int, Dom> $schema
	 */
	protected ArrayObject $schema;

	/**
	 * Initialize the instance with a new DOMDocument and an empty schema.
	 *
	 * @since  1.0.0
	 * @access public
	 */
	public function __construct() {
		$this->dom    = new DOMDocument();
		$this->schema = new ArrayObject();
	}

	/**
	 * Add a Dom node to the collection.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  Dom $node The node to add to the schema.
	 * @return void
	 */
	public function add( Dom $node ): void {
		$this->schema->append( $node );
	}

	/**
	 * Retrieve all Dom nodes currently registered in the schema.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return Dom[] Array of registered Dom nodes.
	 */
	public function get_schema(): array {
		return $this->schema->getArrayCopy();
	}

	/**
	 * Generate the HTML output by rendering the node structure.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  array<string, array<string, bool>> $allowed_html Optional. Allowed HTML tags and attributes for wp_kses(). Default empty array.
	 * @return string The generated HTML markup.
	 */
	public function view( array $allowed_html = [] ): string {
		$view      = new View();
		$output    = $view->render( $this->get_schema(), $allowed_html );
		$this->dom = $view->dom;

		return $output;
	}
}

