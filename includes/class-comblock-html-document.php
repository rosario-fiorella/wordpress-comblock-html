<?php
/**
 * Manages the construction of the HTML document using Comblock_Html_Dom objects.
 *
 * @package    Comblock_Html
 * @subpackage Comblock_Html/Includes
 * @author     Rosario Fiorella
 * @since      1.0.0
 */

declare(strict_types=1);

/**
 * Class Comblock_Html_Document.
 *
 * Builds and renders a complete DOMDocument from Comblock_Html_Dom node trees.
 *
 * @since 1.0.0
 */
class Comblock_Html_Document {

	/**
	 * The DOMDocument representing the entire HTML document.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    DOMDocument $dom
	 */
	public DOMDocument $dom;

	/**
	 * Collection of Comblock_Html_Dom nodes to be inserted into the document.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    ArrayObject<int, Comblock_Html_Dom> $schema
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
	 * Add a Comblock_Html_Dom node to the collection.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  Comblock_Html_Dom $node The node to add to the schema.
	 * @return void
	 */
	public function add( Comblock_Html_Dom $node ): void {
		$this->schema->append( $node );
	}

	/**
	 * Generate the HTML output by processing the node structure and returning the markup.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string The generated HTML markup.
	 */
	public function view(): string {
		$this->process( $this->schema->getArrayCopy() );

		$html = $this->dom->saveHTML();

		return false !== $html ? $html : '';
	}

	/**
	 * Recursively build DOM nodes from the Comblock_Html_Dom node structure.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @param  Comblock_Html_Dom[] $scheme Optional. Array of nodes to process. Default empty array.
	 * @param  DOMElement|null     $parent Optional. The parent DOM node where children will be appended. If null, appends to the root. Default null.
	 * @return void
	 */
	protected function process( array $scheme = [], ?DOMElement $parent = null ): void {
		foreach ( $scheme as $node ) {
			/**
			 * Newly created DOM node.
			 *
			 * @var DOMElement $element
			 */
			$element = $this->dom->createElement( $node->get_tag(), $node->get_value() );

			foreach ( $node->get_attributes() as $name => $value ) {
				$element->setAttribute( $name, $value );
			}

			if ( null !== $parent ) {
				/**
				 * Newly appended child node.
				 *
				 * @var DOMElement $child
				 */
				$child = $parent->appendChild( $element );
			} else {
				/**
				 * Newly appended root node.
				 *
				 * @var DOMElement $child
				 */
				$child = $this->dom->appendChild( $element );
			}

			if ( $node->has_children() ) {
				$this->process( $node->get_children(), $child );
			}
		}
	}
}
