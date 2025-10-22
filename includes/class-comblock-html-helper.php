<?php

/**
 * Helper functions to easily create Comblock_Html_Dom elements for common HTML tags.
 *
 * @since 1.0.0
 * @package comblock-html
 * @subpackage comblock-html/includes
 * @author Rosario Fiorella
 */

namespace Comblock_Html_Helper;

use Comblock_Html_Dom;

/**
 * Creates a generic DOM element with the specified tag.
 *
 * @since 1.0.0
 * @param string $tag The HTML tag name.
 * @return Comblock_Html_Dom The created DOM element.
 */
function tag(string $tag): Comblock_Html_Dom
{
    return new Comblock_Html_Dom($tag);
}

/**
 * Creates an anchor <a> element with href, label text and target attribute.
 *
 * @since 1.0.0
 * @param string $href The URL the link points to.
 * @param string $label The link text.
 * @param string $target The link target (_self, _blank, etc.). Default is '_self'.
 * @return Comblock_Html_Dom The created anchor element.
 */
function a(string $href, string $label, string $target = '_self'): Comblock_Html_Dom
{
    return tag('a')->href($href)->target($target)->text($label);
}

/**
 * Creates a <div> element.
 *
 * @since 1.0.0
 * @return Comblock_Html_Dom The created div element.
 */
function div(): Comblock_Html_Dom
{
    return tag('div');
}

/**
 * Creates a <p> paragraph element with optional text content.
 *
 * @since 1.0.0
 * @param string $text The paragraph text content. Default is empty string.
 * @return Comblock_Html_Dom The created paragraph element.
 */
function p(string $text = ''): Comblock_Html_Dom
{
    return tag('p')->text($text);
}

/**
 * Creates an <img> element with src and alt attributes.
 *
 * @since 1.0.0
 * @param string $src The image source URL.
 * @param string $alt The alternative text for the image. Default is empty string.
 * @return Comblock_Html_Dom The created img element.
 */
function img(string $src, string $alt = ''): Comblock_Html_Dom
{
    return tag('img')->src($src)->alt($alt);
}

/**
 * Creates a <form> element with action and method attributes.
 *
 * @since 1.0.0
 * @param string $action The form submission URL.
 * @param string $method The HTTP method used when submitting the form. Default is 'post'.
 * @return Comblock_Html_Dom The created form element.
 */
function form(string $action, string $method = 'post'): Comblock_Html_Dom
{
    return tag('form')->action($action)->attr('method', $method);
}

/**
 * Creates a <fieldset> element.
 *
 * @since 1.0.0
 * @return Comblock_Html_Dom The created fieldset element.
 */
function fieldset(): Comblock_Html_Dom
{
    return tag('fieldset');
}

/**
 * Creates a <legend> element.
 *
 * @since 1.0.0
 * @return Comblock_Html_Dom The created legend element.
 */
function legend(): Comblock_Html_Dom
{
    return tag('legend');
}

/**
 * Creates a <label> element with a for attribute.
 *
 * @since 1.0.0
 * @param string $for The id of the form element this label is associated with.
 * @return Comblock_Html_Dom The created label element.
 */
function label(string $for): Comblock_Html_Dom
{
    return tag('label')->for($for);
}

/**
 * Creates a <figcaption> element.
 *
 * @since 1.0.0
 * @return Comblock_Html_Dom The created figcaption element.
 */
function figcaption(): Comblock_Html_Dom
{
    return tag('figcaption');
}

/**
 * Creates a <figure> element.
 *
 * @since 1.0.0
 * @return Comblock_Html_Dom The created figure element.
 */
function figure(): Comblock_Html_Dom
{
    return tag('figure');
}

/**
 * Creates an <input> element with name, type, and optional value.
 *
 * @since 1.0.0
 * @param string $name The input's name attribute.
 * @param string $type The input type attribute (text, checkbox, etc.).
 * @param string $value The input value attribute. Default is empty string.
 * @return Comblock_Html_Dom The created input element.
 */
function input(string $name, string $type, string $value = ''): Comblock_Html_Dom
{
    return tag('input')->type($type)->name($name)->value($value);
}

/**
 * Creates a checkbox input element.
 *
 * @since 1.0.0
 * @param string $name The input's name attribute.
 * @param string $value The checkbox value attribute. Default is empty string.
 * @return Comblock_Html_Dom The created checkbox input element.
 */
function checkbox(string $name, string $value = ''): Comblock_Html_Dom
{
    return input($name, 'checkbox', $value);
}

/**
 * Creates a radio input element.
 *
 * @since 1.0.0
 * @param string $name The input's name attribute.
 * @param string $value The radio button value attribute. Default is empty string.
 * @return Comblock_Html_Dom The created radio input element.
 */
function radio(string $name, string $value = ''): Comblock_Html_Dom
{
    return input($name, 'radio', $value);
}

/**
 * Creates a password input element with optional placeholder.
 *
 * @since 1.0.0
 * @param string $name The input's name attribute.
 * @param string $value The input value attribute. Default is empty string.
 * @param string $placeholder Placeholder text for the input. Default is empty string.
 * @return Comblock_Html_Dom The created password input element.
 */
function password(string $name, string $value = '', string $placeholder = ''): Comblock_Html_Dom
{
    return input($name, 'password', $value)->placeholder($placeholder);
}

/**
 * Creates a <textarea> element with name, placeholder, and content.
 *
 * @since 1.0.0
 * @param string $name The textarea name attribute.
 * @param string $placeholder The placeholder text.
 * @param string $content The text content inside the textarea. Default is empty string.
 * @return Comblock_Html_Dom The created textarea element.
 */
function textarea(string $name, string $placeholder, string $content = ''): Comblock_Html_Dom
{
    return tag('textarea')->name($name)->textarea($content)->placeholder($placeholder);
}

/**
 * Creates a <select> element with the specified name.
 *
 * @since 1.0.0
 * @param string $name The select element's name attribute.
 * @return Comblock_Html_Dom The created select element.
 */
function select(string $name): Comblock_Html_Dom
{
    return tag('select')->name($name);
}

/**
 * Creates an <option> element with value and label text.
 *
 * @since 1.0.0
 * @param string $value The option value attribute.
 * @param string $label The displayed text for the option.
 * @return Comblock_Html_Dom The created option element.
 */
function option(string $value, string $label): Comblock_Html_Dom
{
    return tag('option')->value($value)->text($label);
}

/**
 * Creates an unordered list <ul> element.
 *
 * @since 1.0.0
 * @return Comblock_Html_Dom The created ul element.
 */
function ul(): Comblock_Html_Dom
{
    return tag('ul');
}

/**
 * Creates an ordered list <ol> element.
 *
 * @since 1.0.0
 * @return Comblock_Html_Dom The created ol element.
 */
function ol(): Comblock_Html_Dom
{
    return tag('ol');
}

/**
 * Creates a list item <li> element.
 *
 * @since 1.0.0
 * @return Comblock_Html_Dom The created li element.
 */
function li(): Comblock_Html_Dom
{
    return tag('li');
}

/**
 * Creates a reset button with the given label.
 *
 * @since 1.0.0
 * @param string $label The button text.
 * @return Comblock_Html_Dom The created button element with type reset.
 */
function reset(string $label): Comblock_Html_Dom
{
    return tag('button')->type('reset')->text($label);
}

/**
 * Creates a submit button with the given label.
 *
 * @since 1.0.0
 * @param string $label The button text.
 * @return Comblock_Html_Dom The created button element with type submit.
 */
function submit(string $label): Comblock_Html_Dom
{
    return tag('button')->type('submit')->text($label);
}
