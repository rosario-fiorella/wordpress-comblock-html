<?php
/**
 * Represents a DOM element within the Comblock HTML system.
 *
 * @package    Comblock_Html
 * @subpackage Comblock_Html/Includes
 * @author     Rosario Fiorella
 * @since      1.0.0
 */

declare(strict_types=1);

/**
 * Class Comblock_Html_Dom.
 *
 * Models a single HTML DOM element with attributes, content, and child nodes.
 *
 * @since 1.0.0
 */
class Comblock_Html_Dom {

	use Comblock_Html_Attribute;
	use Comblock_Html_Children;
	use Comblock_Html_Content;

	/**
	 * The HTML tag name for this DOM element.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string
	 */
	protected string $tag = '';

	/**
	 * Initialize the DOM element with a sanitized tag name.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $tag The name of the HTML tag.
	 */
	public function __construct( string $tag ) {
		$this->tag = sanitize_key( $tag );
	}

	/**
	 * Retrieve the tag name of this DOM element.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string The HTML tag name.
	 */
	public function get_tag(): string {
		return $this->tag;
	}
}
