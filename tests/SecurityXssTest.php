<?php
/**
 * Security unit tests verifying XSS escaping and sanitization across the HTML builder.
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
use function Comblock\Html\Helper\div;
use function Comblock\Html\Helper\form;
use function Comblock\Html\Helper\img;
use function Comblock\Html\Helper\input;
use function Comblock\Html\Helper\p;
use function Comblock\Html\Helper\tag;
use function Comblock\Html\Helper\textarea;

/**
 * Class SecurityXssTest.
 *
 * Tests tag sanitization, attribute breakout prevention, URL protocol filtering,
 * and content escaping against untrusted Cross-Site Scripting (XSS) inputs.
 *
 * @since 1.0.0
 */
class SecurityXssTest extends WP_UnitTestCase {

	/**
	 * Verify that untrusted tag names and attribute breakout inputs are safely delimited.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function test_untrusted_tags_and_attribute_breakouts_are_escaped(): void {
		$document = new Document();

		$untrusted_node = tag( 'div onload="alert(1)"' )
			->id( 'x" autofocus onfocus="alert(1)' )
			->title( '"><script>alert("xss")</script>' )
			->css( 'card" onmouseover="alert(1)' )
			->style( 'width" onclick="alert(1)', '100px;background:url(javascript:alert(1))' )
			->attr( 'data-payload', '\'" onload="alert(1)' );

		$untrusted_input = input( 'user" onfocus="alert(1)', 'text" autofocus="', '" onmouseover="alert(1)' )
			->placeholder( '" onclick="alert(1)' );

		$document->add( $untrusted_node );
		$document->add( $untrusted_input );

		$output = $document->view();

		$this->assertSame( 'divonloadalert1', $untrusted_node->get_tag() );
		$this->assertStringNotContainsString( '<script>', $output );
		$this->assertStringContainsString( 'id=\'x" autofocus onfocus="alert(1)\'', $output );
		$this->assertStringContainsString( 'class=\'card" onmouseover="alert(1)\'', $output );
		$this->assertStringContainsString( 'placeholder=\'" onclick="alert(1)\'', $output );
	}

	/**
	 * Verify that disallowed URL protocols are stripped from href, src, action, attr(), and URL content.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function test_disallowed_url_protocols_are_blocked(): void {
		$document = new Document();

		$untrusted_urls = div()
			->append( a( 'javascript:alert(1)', 'Untrusted Link' ) )
			->append( tag( 'a' )->attr( 'href', 'javascript:alert(2)' )->text( 'Direct Attr Link' ) )
			->append( img( 'javascript:alert(1)', '" onerror="alert(1)' ) )
			->append( form( 'data:text/html,<script>alert(1)</script>' ) )
			->append( tag( 'span' )->url( 'vbscript:msgbox("xss")' ) );

		$document->add( $untrusted_urls );

		$output = $document->view();

		$this->assertStringNotContainsString( 'javascript:', $output );
		$this->assertStringNotContainsString( 'data:text/html', $output );
		$this->assertStringNotContainsString( 'vbscript:', $output );
		$this->assertStringContainsString( '<a href="" target="_self">Untrusted Link</a>', $output );
		$this->assertStringContainsString( '<a href="">Direct Attr Link</a>', $output );
		$this->assertStringContainsString( '<img src="" alt=\'" onerror="alert(1)\'>', $output );
		$this->assertStringContainsString( '<form action="" method="post"></form>', $output );
		$this->assertStringContainsString( '<span></span>', $output );
	}

	/**
	 * Verify that script tags and event handlers inside text, textarea, and HTML content are neutralized.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function test_script_injection_in_content_is_neutralized(): void {
		$document = new Document();

		$allowed_html = [
			'p' => [ 'class' => true ],
		];

		$untrusted_content = div()
			->append( p( '<script>alert("xss")</script><img src=x onerror=alert(1)>' ) )
			->append( textarea( 'xss_area', '" onfocus="alert(1)', '</textarea><script>alert(1)</script>' ) )
			->append(
				div()->html( '<p onclick="alert(1)">Safe text</p><script>runPayload()</script><iframe src="https://example.com"></iframe>', $allowed_html )
			);

		$document->add( $untrusted_content );

		$output = $document->view();

		$this->assertStringNotContainsString( '<script>', $output );
		$this->assertStringNotContainsString( '<iframe', $output );
		$this->assertStringNotContainsString( '<img', $output );
		$this->assertStringNotContainsString( 'onclick="alert(1)"', $output );
		$this->assertStringContainsString( '<p>&lt;script&gt;alert("xss")&lt;/script&gt;&lt;img src=x onerror=alert(1)&gt;</p>', $output );
		$this->assertStringContainsString( '&lt;/textarea&gt;&lt;script&gt;alert(1)&lt;/script&gt;', $output );
	}
}
