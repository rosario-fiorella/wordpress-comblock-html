=== Comblock HTML ===
Contributors: rosdeveloper
Tags: html builder, html ui, user interface, ssr, server side rendering
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 8.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Provides a fluent service class and helper functions to generate safe, validated, and minified HTML user interfaces and forms.

== Description ==

Comblock HTML is a developer-oriented WordPress plugin that allows you to build HTML page templates for your theme or create admin pages within your plugins using a simple, fluent, and secure HTML builder.

The plugin internally uses PHP's `DOMDocument` class to generate and validate HTML markup during compilation, while leveraging native WordPress escaping functions to ensure safer and cleaner output.

Key features include:

* Safe handling and automatic escaping of HTML content and attributes
* Helper functions for fast creation of common HTML tags and form controls
* Support for HTML attributes using a clean, fluent syntax
* Minified HTML output for optimal performance

== Installation ==

1. Upload the `comblock-html` folder to the `/wp-content/plugins/` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.

== Frequently Asked Questions ==

= How do I use the plugin? =

You can instantiate `Comblock_Html_Document` and use the fluent tag helpers to add elements, nest children, and set attributes programmatically. For detailed usage examples and the full documentation, visit the project repository on GitHub:

https://github.com/rosario-fiorella/wordpress-comblock-html/

= What PHP and WordPress versions are supported? =

This plugin requires PHP 8.4 or higher and WordPress 6.0 or higher. It has been tested up to WordPress 6.8.

== Changelog ==

= 1.0.0 =
* Initial stable release with core HTML builder functionality using `DOMDocument`.
* Added support for nested tags, content escaping, and fluent attribute helpers.
* Added minified and validated HTML output.
