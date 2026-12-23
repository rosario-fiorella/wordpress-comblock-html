<?php
/**
 * Integration test verifying complete HTML document rendering across all library features.
 *
 * @package    Comblock\Html
 * @subpackage Comblock\Html\Tests
 * @since      1.0.0
 */

declare(strict_types=1);

namespace Comblock\Html\Tests;

use Comblock\Html\Document;
use WP_UnitTestCase;
use function Comblock\Html\Helper\a;
use function Comblock\Html\Helper\checkbox;
use function Comblock\Html\Helper\div;
use function Comblock\Html\Helper\fieldset;
use function Comblock\Html\Helper\figcaption;
use function Comblock\Html\Helper\figure;
use function Comblock\Html\Helper\form;
use function Comblock\Html\Helper\img;
use function Comblock\Html\Helper\input;
use function Comblock\Html\Helper\label;
use function Comblock\Html\Helper\legend;
use function Comblock\Html\Helper\li;
use function Comblock\Html\Helper\ol;
use function Comblock\Html\Helper\option;
use function Comblock\Html\Helper\p;
use function Comblock\Html\Helper\password;
use function Comblock\Html\Helper\radio;
use function Comblock\Html\Helper\reset;
use function Comblock\Html\Helper\select;
use function Comblock\Html\Helper\submit;
use function Comblock\Html\Helper\tag;
use function Comblock\Html\Helper\textarea;
use function Comblock\Html\Helper\ul;

/**
 * Class HtmlRenderingTest.
 *
 * Builds a comprehensive HTML tree covering every helper, attribute, content method,
 * and escaping rule, then compares the rendered output against the expected markup.
 *
 * @since 1.0.0
 */
class HtmlRenderingTest extends WP_UnitTestCase {

	/**
	 * Verify complete HTML rendering against expected output string.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function test_full_html_structure_matches_expected_output(): void {
		$document = new Document();

		// 1. Custom tag with sanitized key, general attributes, removal, clearing, and content methods.
		$custom_header = tag( 'HEADER_Custom' )
			->id( 'main-header' )
			->lang( 'en' )
			->title( 'Site Header & Title' )
			->css( 'header-primary' )
			->css( 'sticky-top' )
			->style( 'margin', '0px' )
			->style( 'padding', '12px' )
			->attr( 'data-temp', 'remove-me' )
			->remove_attribute( 'data-temp' )
			->attr( 'data-raw', 'raw-val', false )
			->onclick( "handleClick('header')" );

		// 2. Paragraph, anchor, figure, figcaption, and image helpers.
		$media_section = div()
			->id( 'media-section' )
			->append( p( 'Welcome <user> & friends!' ) )
			->append(
				p()
					->html( '<strong>Bold</strong> <script>alert(1)</script> text' )
			)
			->append(
				tag( 'span' )
					->url( 'https://example.com' )
			)
			->append(
				tag( 'small' )
					->text( 'Temporary text' )
					->clear()
			)
			->append(
				a( 'https://example.com', 'Read Docs', '_blank' )
			)
			->append(
				figure()
					->append(
						img( 'https://example.com', 'Sample "Photo"' )
							->width( 800 )
							->height( 600 )
					)
					->append( figcaption()->text( 'Image caption' ) )
			);

		// 3. Ordered and unordered lists.
		$lists_section = div()
			->id( 'lists-section' )
			->append(
				ul()
					->append( li()->text( 'Unordered 1' ) )
					->append( li()->text( 'Unordered 2' ) )
			)
			->append(
				ol()
					->append( li()->text( 'Ordered 1' ) )
					->append( li()->text( 'Ordered 2' ) )
			);

		// 4. Complete form with fieldset, legend, labels, inputs, textarea, select, and buttons.
		$form_section = form( 'https://example.com', 'post' )
			->id( 'user-form' )
			->append(
				fieldset()
					->append( legend()->text( 'User Registration' ) )
					->append( label( 'username' )->text( 'Username' ) )
					->append(
						input( 'username', 'text', 'john_doe' )
							->id( 'username' )
							->placeholder( 'Enter username' )
					)
					->append(
						password( 'user_pass', 'secret', 'Enter password' )
							->id( 'user-pass' )
					)
					->append( checkbox( 'terms', 'accepted' )->id( 'terms' ) )
					->append( radio( 'role', 'editor' )->id( 'role-editor' ) )
					->append(
						textarea( 'bio', 'Write your bio', 'Line 1 & <tag>' )
							->id( 'bio' )
					)
					->append(
						select( 'country' )
							->id( 'country' )
							->append( option( 'it', 'Italy' ) )
							->append( option( 'us', 'United States' ) )
					)
					->append( reset( 'Reset Form' ) )
					->append( submit( 'Save Profile' ) )
			);

		// 5. Verify attribute clearing on a dedicated node.
		$cleared_node = div()
			->id( 'temp-id' )
			->css( 'temp-class' )
			->clear_attributes();

		// Assert inspection methods on nodes.
		$this->assertSame( 'header_custom', $custom_header->get_tag() );
		$this->assertTrue( $custom_header->has_attribute( 'id' ) );
		$this->assertFalse( $custom_header->has_attribute( 'data-temp' ) );
		$this->assertSame( 'main-header', $custom_header->get_attribute( 'id' ) );
		$this->assertNull( $custom_header->get_attribute( 'non-existent' ) );
		$this->assertCount( 7, $custom_header->get_attributes() );

		$this->assertTrue( $media_section->has_children() );
		$this->assertSame( 6, $media_section->count_children() );
		$this->assertCount( 6, $media_section->get_children() );
		$this->assertSame( 'p', $media_section->get_child( 0 )?->get_tag() );
		$this->assertNull( $media_section->get_child( 99 ) );
		$this->assertSame( 'https://example.com', $media_section->get_child( 2 )?->get_value() );

		$document->add( $custom_header );
		$document->add( $media_section );
		$document->add( $lists_section );
		$document->add( $form_section );
		$document->add( $cleared_node );

        $expected_html  = sprintf(
            '<header_custom id="main-header" lang="en" title="Site Header &amp;amp; Title" class=" header-primary sticky-top" style="margin:0px;padding:12px;" data-raw="raw-val" onclick="handleClick(%sheader%s)"></header_custom>',
            "\\'",
            "\\'"
        );
		$expected_html .= '<div id="media-section">';
		$expected_html .= '<p>Welcome &lt;user&gt; &amp; friends!</p>';
		$expected_html .= '<p>&lt;strong&gt;Bold&lt;/strong&gt; alert(1) text</p>';
		$expected_html .= '<span>https://example.com</span>';
		$expected_html .= '<small></small>';
		$expected_html .= '<a href="https://example.com" target="_blank">Read Docs</a>';
		$expected_html .= '<figure><img src="https://example.com" alt="Sample &amp;quot;Photo&amp;quot;" width="800" height="600"><figcaption>Image caption</figcaption></figure>';
		$expected_html .= '</div>';
		$expected_html .= '<div id="lists-section">';
		$expected_html .= '<ul><li>Unordered 1</li><li>Unordered 2</li></ul>';
		$expected_html .= '<ol><li>Ordered 1</li><li>Ordered 2</li></ol>';
		$expected_html .= '</div>';
		$expected_html .= '<form action="https://example.com" method="post" id="user-form">';
		$expected_html .= '<fieldset>';
		$expected_html .= '<legend>User Registration</legend>';
		$expected_html .= '<label for="username">Username</label>';
		$expected_html .= '<input type="text" name="username" value="john_doe" id="username" placeholder="Enter username">';
		$expected_html .= '<input type="password" name="user_pass" value="secret" placeholder="Enter password" id="user-pass">';
		$expected_html .= '<input type="checkbox" name="terms" value="accepted" id="terms">';
		$expected_html .= '<input type="radio" name="role" value="editor" id="role-editor">';
		$expected_html .= '<textarea name="bio" placeholder="Write your bio" id="bio">Line 1 &amp; &lt;tag&gt;</textarea>';
		$expected_html .= '<select name="country" id="country"><option value="it">Italy</option><option value="us">United States</option></select>';
		$expected_html .= '<button type="reset">Reset Form</button>';
		$expected_html .= '<button type="submit">Save Profile</button>';
		$expected_html .= '</fieldset>';
		$expected_html .= '</form>';
		$expected_html .= '<div></div>' . "\n";

		$this->assertSame( $expected_html, $document->view() );
	}
}
