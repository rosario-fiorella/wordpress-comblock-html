<?php
/**
 * Represents a DOM element within the Comblock HTML system.
 *
 * @package Comblock\Html
 * @since   1.0.0
 */

declare(strict_types=1);

namespace Comblock\Html;

use Comblock\Html\Traits\AttributeTrait;
use Comblock\Html\Traits\ChildrenTrait;
use Comblock\Html\Traits\ContentTrait;

/**
 * Class Dom.
 *
 * Models a single HTML DOM element with attributes, content, and child nodes.
 *
 * @since 1.0.0
 */
class Dom {

	use AttributeTrait;
	use ChildrenTrait;
	use ContentTrait;

	/**
	 * Initialize the DOM element with a sanitized tag name.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $tag The name of the HTML tag.
	 */
	public function __construct(
		public private(set) string $tag = ''
	) {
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
