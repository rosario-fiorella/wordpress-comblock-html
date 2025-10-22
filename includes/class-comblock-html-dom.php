<?php

/**
 * Represents a DOM element within the comblock-html system.
 *
 * @since 1.0.0
 * @package comblock-html
 * @subpackage comblock-html/includes
 * @author Rosario Fiorella
 */
class Comblock_Html_Dom
{
    use Comblock_Html_Attribute;
    use Comblock_Html_Content;
    use Comblock_Html_Children;

    /**
     * The HTML tag name for this DOM element.
     *
     * @since 1.0.0
     * @access protected
     * @var string
     */
    protected string $tag = '';

    /**
     * Initializes the DOM element with a sanitized tag name.
     *
     * @since 1.0.0
     * @param string $tag The name of the HTML tag.
     */
    public function __construct(string $tag)
    {
        $this->tag = sanitize_key($tag);
    }

    /**
     * Retrieves the tag name of this DOM element.
     *
     * @since 1.0.0
     * @return string The HTML tag name.
     */
    public function get_tag(): string
    {
        return $this->tag;
    }
}
