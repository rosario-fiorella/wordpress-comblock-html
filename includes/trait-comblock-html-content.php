<?php

/**
 * Trait for handling HTML content in a secure way
 * 
 * @since 1.0.0
 * @package comblock-html
 * @subpackage comblock-html/includes
 * @author Rosario Fiorella
 */
trait Comblock_Html_Content
{
    /**
     * Holds the content value
     * 
     * @since 1.0.0
     * @var string
     */
    protected string $value = '';

    /**
     * Set escaped text content
     * 
     * @since 1.0.0
     * @param string $text The text to be escaped and set
     * @return self
     */
    public function text(string $text): self
    {
        $this->value = esc_html($text);
        return $this;
    }

    /**
     * Set escaped textarea content
     * 
     * @since 1.0.0
     * @param string $textarea The textarea content to be escaped and set
     * @return self
     */
    public function textarea(string $textarea): self
    {
        $this->value = esc_textarea($textarea);
        return $this;
    }

    /**
     * Set raw HTML content
     * 
     * @since 1.0.0
     * @param string $html Pre-sanitized HTML content
     * @return self
     */
    public function html(string $html): self
    {
        $this->value = wp_kses_post($html);
        return $this;
    }

    /**
     * Set URL content
     * 
     * @since 1.0.0
     * @param string $url The URL to be escaped and set
     * @return self
     */
    public function url(string $url): self
    {
        $this->value = esc_url($url);
        return $this;
    }

    /**
     * Clear the current content
     * 
     * @since 1.0.0
     * @return self
     */
    public function clear(): self
    {
        $this->value = '';
        return $this;
    }

    /**
     * Get the current content value
     * 
     * @since 1.0.0
     * @return string The current content value
     */
    public function get_value(): string
    {
        return $this->value;
    }
}
