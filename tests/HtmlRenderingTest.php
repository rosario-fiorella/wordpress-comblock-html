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
 * Tests tag sanitization, attribute manipulation, content rendering,
 * media elements, lists, and complete HTML form generation.
 *
 * @since 1.0.0
 */
class HtmlRenderingTest extends WP_UnitTestCase {

	/**
	 * Verify tag sanitization, attribute manipulation, URL filtering, and clean CSS class rendering.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function test_tag_sanitization_and_attributes(): void {
		$document = new Document();

		$header = tag( 'HEADER_Custom' )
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
			->attr( 'data-chain', 'part1' )
			->concat( 'data-chain', '-part2' )
			->attr( 'href', 'javascript:alert(1)' )
			->onclick( "handleClick('header')" );

		$cleared = div()
			->id( 'temp-id' )
			->css( 'temp-class' )
			->clear_attributes();

		$this->assertSame( 'header_custom', $header->get_tag() );
		$this->assertTrue( $header->has_attribute( 'id' ) );
		$this->assertFalse( $header->has_attribute( 'data-temp' ) );
		$this->assertSame( 'main-header', $header->get_attribute( 'id' ) );
		$this->assertSame( 'part1-part2', $header->get_attribute( 'data-chain' ) );
		$this->assertSame( '', $header->get_attribute( 'href' ) );
		$this->assertNull( $header->get_attribute( 'non-existent' ) );
		$this->assertCount( 9, $header->get_attributes() );

		$document->add( $header );
		$document->add( $cleared );

		$expected  = '<header_custom id="main-header" lang="en" title="Site Header &amp; Title" class="header-primary sticky-top" style="margin:0px;padding:12px;" data-raw="raw-val" data-chain="part1-part2" href="" onclick="handleClick(\'header\')"></header_custom>';
		$expected .= '<div></div>' . "\n";

		$this->assertSame( $expected, $document->view() );
	}

	/**
	 * Verify content methods, links, ordered/unordered lists, media elements, and child inspection.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function test_content_links_lists_and_media_rendering(): void {
		$document = new Document();

		$media_section = div()
			->id( 'media-section' )
			->append( p( 'Welcome <user> & friends!' ) )
			->append( tag( 'span' )->url( 'https://example.com' ) )
			->append( tag( 'small' )->text( 'Temporary text' )->clear() )
			->append( a( 'https://example.com', 'Read "Docs"', '_blank' ) )
			->append(
				figure()
					->append( img( 'https://example.com', 'Sample "Photo" & Banner' )->width( 800 )->height( 600 ) )
					->append( figcaption()->text( 'Image & Caption' ) )
			);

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

		$this->assertTrue( $media_section->has_children() );
		$this->assertSame( 5, $media_section->count_children() );
		$this->assertCount( 5, $media_section->get_children() );
		$this->assertSame( 'p', $media_section->get_child( 0 )?->get_tag() );
		$this->assertNull( $media_section->get_child( 99 ) );
		$this->assertSame( 'https://example.com', $media_section->get_child( 1 )?->get_value() );

		$document->add( $media_section );
		$document->add( $lists_section );

		$expected  = '<div id="media-section">';
		$expected .= '<p>Welcome &lt;user&gt; &amp; friends!</p>';
		$expected .= '<span>https://example.com</span>';
		$expected .= '<small></small>';
		$expected .= '<a href="https://example.com" target="_blank">Read "Docs"</a>';
		$expected .= '<figure><img src="https://example.com" alt=\'Sample "Photo" &amp; Banner\' width="800" height="600"><figcaption>Image &amp; Caption</figcaption></figure>';
		$expected .= '</div>';
		$expected .= '<div id="lists-section">';
		$expected .= '<ul><li>Unordered 1</li><li>Unordered 2</li></ul>';
		$expected .= '<ol><li>Ordered 1</li><li>Ordered 2</li></ol>';
		$expected .= '</div>' . "\n";

		$this->assertSame( $expected, $document->view() );
	}

	/**
	 * Verify complete HTML form rendering across diverse input types, states, and view() idempotency.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function test_complete_form_rendering_and_view_idempotency(): void {
		$document = new Document();

		$form_section = form( 'https://example.com', 'post' )
			->id( 'user-form' )
			->css( 'form-main' )
			->attr( 'enctype', 'multipart/form-data' )
			->append(
				fieldset()
					->append( legend()->text( 'Account & Profile Registration' ) )
					->append( input( 'csrf_token', 'hidden', 'tok_987654' )->id( 'csrf-token' ) )
					->append( label( 'username' )->text( 'Username' ) )
					->append(
						input( 'username', 'text', 'john_doe' )
							->id( 'username' )
							->placeholder( 'Enter username' )
							->attr( 'required', 'required' )
							->attr( 'maxlength', '32' )
					)
					->append( label( 'user-email' )->text( 'Email Address' ) )
					->append(
						input( 'user_email', 'email', 'john@example.com' )
							->id( 'user-email' )
							->placeholder( 'name@example.com' )
							->attr( 'required', 'required' )
					)
					->append( label( 'user-phone' )->text( 'Phone Number' ) )
					->append(
						input( 'user_phone', 'tel', '+39 055 1234567' )
							->id( 'user-phone' )
							->placeholder( '+39 ...' )
					)
					->append( label( 'user-website' )->text( 'Website' ) )
					->append(
						input( 'user_website', 'url', 'https://example.com' )
							->id( 'user-website' )
							->placeholder( 'https://...' )
					)
					->append( label( 'user-age' )->text( 'Age' ) )
					->append(
						input( 'user_age', 'number', '30' )
							->id( 'user-age' )
							->attr( 'min', '18' )
							->attr( 'max', '99' )
							->attr( 'step', '1' )
					)
					->append( label( 'birth-date' )->text( 'Birth Date' ) )
					->append(
						input( 'birth_date', 'date', '1996-05-15' )
							->id( 'birth-date' )
							->attr( 'readonly', 'readonly' )
					)
					->append( label( 'user-pass' )->text( 'Password' ) )
					->append(
						password( 'user_pass', 'secret', 'Enter password' )
							->id( 'user-pass' )
							->attr( 'required', 'required' )
					)
					->append( label( 'terms' )->text( 'Accept Terms & Privacy' ) )
					->append( checkbox( 'terms', 'accepted' )->id( 'terms' )->attr( 'checked', 'checked' )->attr( 'required', 'required' ) )
					->append( label( 'newsletter' )->text( 'Weekly Newsletter' ) )
					->append( checkbox( 'newsletter', '1' )->id( 'newsletter' )->attr( 'disabled', 'disabled' ) )
					->append( label( 'role-editor' )->text( 'Editor' ) )
					->append( radio( 'role', 'editor' )->id( 'role-editor' )->attr( 'checked', 'checked' ) )
					->append( label( 'role-admin' )->text( 'Administrator' ) )
					->append( radio( 'role', 'admin' )->id( 'role-admin' ) )
					->append( label( 'bio' )->text( 'Biography' ) )
					->append(
						textarea( 'bio', 'Write your bio', 'Line 1 & <tag> "quote"' )
							->id( 'bio' )
							->attr( 'rows', '4' )
					)
					->append( label( 'country' )->text( 'Country' ) )
					->append(
						select( 'country' )
							->id( 'country' )
							->attr( 'required', 'required' )
							->append(
								tag( 'optgroup' )
									->attr( 'label', 'Europe' )
									->append( option( 'it', 'Italy' )->attr( 'selected', 'selected' ) )
									->append( option( 'ch', 'Switzerland' ) )
							)
							->append(
								tag( 'optgroup' )
									->attr( 'label', 'North America' )
									->append( option( 'us', 'United States' ) )
									->append( option( 'ca', 'Canada' )->attr( 'disabled', 'disabled' ) )
							)
					)
					->append( reset( 'Reset Form' )->css( 'btn btn-secondary' ) )
					->append( submit( 'Save Profile' )->css( 'btn btn-primary' ) )
			);

		$document->add( $form_section );

		$expected  = '<form action="https://example.com" method="post" id="user-form" class="form-main" enctype="multipart/form-data">';
		$expected .= '<fieldset>';
		$expected .= '<legend>Account &amp; Profile Registration</legend>';
		$expected .= '<input type="hidden" name="csrf_token" value="tok_987654" id="csrf-token">';
		$expected .= '<label for="username">Username</label>';
		$expected .= '<input type="text" name="username" value="john_doe" id="username" placeholder="Enter username" required="required" maxlength="32">';
		$expected .= '<label for="user-email">Email Address</label>';
		$expected .= '<input type="email" name="user_email" value="john@example.com" id="user-email" placeholder="name@example.com" required="required">';
		$expected .= '<label for="user-phone">Phone Number</label>';
		$expected .= '<input type="tel" name="user_phone" value="+39 055 1234567" id="user-phone" placeholder="+39 ...">';
		$expected .= '<label for="user-website">Website</label>';
		$expected .= '<input type="url" name="user_website" value="https://example.com" id="user-website" placeholder="https://...">';
		$expected .= '<label for="user-age">Age</label>';
		$expected .= '<input type="number" name="user_age" value="30" id="user-age" min="18" max="99" step="1">';
		$expected .= '<label for="birth-date">Birth Date</label>';
		$expected .= '<input type="date" name="birth_date" value="1996-05-15" id="birth-date" readonly>';
		$expected .= '<label for="user-pass">Password</label>';
		$expected .= '<input type="password" name="user_pass" value="secret" placeholder="Enter password" id="user-pass" required="required">';
		$expected .= '<label for="terms">Accept Terms &amp; Privacy</label>';
		$expected .= '<input type="checkbox" name="terms" value="accepted" id="terms" checked required="required">';
		$expected .= '<label for="newsletter">Weekly Newsletter</label>';
		$expected .= '<input type="checkbox" name="newsletter" value="1" id="newsletter" disabled>';
		$expected .= '<label for="role-editor">Editor</label>';
		$expected .= '<input type="radio" name="role" value="editor" id="role-editor" checked>';
		$expected .= '<label for="role-admin">Administrator</label>';
		$expected .= '<input type="radio" name="role" value="admin" id="role-admin">';
		$expected .= '<label for="bio">Biography</label>';
		$expected .= '<textarea name="bio" placeholder="Write your bio" id="bio" rows="4">Line 1 &amp; &lt;tag&gt; "quote"</textarea>';
		$expected .= '<label for="country">Country</label>';
		$expected .= '<select name="country" id="country" required="required">';
		$expected .= '<optgroup label="Europe"><option value="it" selected>Italy</option><option value="ch">Switzerland</option></optgroup>';
		$expected .= '<optgroup label="North America"><option value="us">United States</option><option value="ca" disabled>Canada</option></optgroup>';
		$expected .= '</select>';
		$expected .= '<button type="reset" class="btn btn-secondary">Reset Form</button>';
		$expected .= '<button type="submit" class="btn btn-primary">Save Profile</button>';
		$expected .= '</fieldset>';
		$expected .= '</form>' . "\n";

		$this->assertSame( $expected, $document->view() );
		$this->assertSame( $expected, $document->view() );
	}
}
