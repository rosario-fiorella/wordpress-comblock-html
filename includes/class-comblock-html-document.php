<?php

/**
 * Manages the construction of the HTML document using Comblock_Html_Dom objects.
 *
 * @package comblock-html
 * @subpackage comblock-html/includes
 */
class Comblock_Html_Document
{
    /**
     * The DOMDocument representing the entire HTML document.
     *
     * @since 1.0.0
     * @var DOMDocument $dom
     */
    public DOMDocument $dom;

    /**
     * Collection of Comblock_Html_Dom nodes to be inserted into the document.
     *
     * @since 1.0.0
     * @access protected
     * @var ArrayObject<int, Comblock_Html_Dom> $schema
     */
    protected ArrayObject $schema;

    /**
     * Initializes the instance with a new DOMDocument and an empty schema.
     *
     * @since 1.0.0
     */
    public function __construct()
    {
        $this->dom = new DOMDocument();
        $this->schema = new ArrayObject();
    }

    /**
     * Adds a Comblock_Html_Dom node to the collection.
     *
     * @since 1.0.0
     * @param Comblock_Html_Dom $node The node to add to the schema.
     */
    public function add(Comblock_Html_Dom $node): void
    {
        $this->schema->append($node);
    }

    /**
     * Generates the HTML output by processing the node structure and returning the markup.
     *
     * @since 1.0.0
     * @return string The generated HTML markup.
     */
    public function view(): string
    {
        $this->process($this->schema->getArrayCopy());

        return $this->dom->saveHTML() ?: '';
    }

    /**
     * Recursive process that builds DOM nodes from the Comblock_Html_Dom node structure.
     *
     * @since 1.0.0
     * @access protected
     * @param Comblock_Html_Dom[] $scheme Array of nodes to process.
     * @param DOMElement|null $parent The parent DOM node where children will be appended. If null, appends to the root.
     */
    protected function process(array $scheme = [], ?DOMElement $parent = null): void
    {
        foreach ($scheme as $node) {
            /** @var Comblock_Html_Dom $node */

            /** @var DOMElement $element Newly created DOM node */
            $element = $this->dom->createElement($node->get_tag(), $node->get_value());

            foreach ($node->get_attributes() as $name => $value) {
                $element->setAttribute($name, $value);
            }

            if ($parent) {
                /** @var DOMElement $child Newly appended child node */
                $child = $parent->appendChild($element);
            } else {
                /** @var DOMElement $child Newly appended child node */
                $child = $this->dom->appendChild($element);
            }

            if ($node->has_children()) {
                $this->process($node->get_children(), $child);
            }
        }
    }
}
