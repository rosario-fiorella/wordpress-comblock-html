=== Comblock HTML ===
Contributors: rosdeveloper
Tags: HTML builder, HTML UI, HTML user interface, SSR, Server Side Rendering
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

WordPress plugin that provides a service class to generate safe and controlled HTML user interfaces and forms.

== Description ==

Comblock HTML is a plugin that allows you to build HTML page templates for your theme or create admin pages within your plugins using a simple and safe HTML builder.

The plugin internally uses the PHP DOMDocument class to generate and validate the HTML code during compilation, ensuring safer and cleaner markup.

Key features include:
- Safe handling and escaping of HTML content
- Helper functions for fast creation of common HTML tags
- Support for HTML attributes with fluent syntax
- Minified output for optimal performance

== Installation ==

1. Upload the `comblock-html` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.

== Frequently Asked Questions ==

= How do I use the plugin? =

You can use the HTML builder to add tags, nest elements, and set attributes in a programmatic way. 
For detailed usage examples and the full guide, visit the project on GitHub:

https://github.com/rosario-fiorella/wordpress-comblock-html/

= What PHP and WordPress versions are supported? =

Requires PHP 7.4 or higher and WordPress 6.0 or higher. Tested up to WordPress 6.5.

== Changelog ==

= 1.0.0 =
* First stable release with core HTML builder functionality using DOMDocument
* Support for nested tags and attribute helpers
* Minified and safe HTML output
