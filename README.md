# comblock/wp-html

Comblock WP HTML is a Composer library for WordPress themes and plugins that provides a fluent, safe, and controlled API to write HTML markup, increasing developer productivity. Escaping is performed internally by leveraging WordPress core sanitization functions and PHP's `DOMDocument` class to validate HTML markup during compilation.

Use this HTML builder to create page templates in your theme or implement admin pages in your plugins.

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Usage Examples](#usage-examples)
  - [Basic Syntax](#basic-syntax)
  - [Short Helper Syntax](#short-helper-syntax)
  - [Optional HTML Sanitization](#optional-html-sanitization)
- [Available Attributes](#available-attributes)
- [Tag List](#tag-list)
  - [Helper Function Signatures](#helper-function-signatures)
  - [Namespace Imports](#namespace-imports)

## Requirements

- PHP 8.4 or higher
- `ext-dom` enabled
- WordPress 6.7 or higher

## Installation

Install the package via Composer inside your WordPress theme or plugin:

```bash
composer require comblock/wp-html
```

Ensure Composer's autoloader is required in your theme or plugin bootstrap file:

```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';
```

## Usage Examples

### Basic Syntax

```php
<?php

declare(strict_types=1);

use Comblock\Html\Document;
use function Comblock\Html\Helper\tag;

// Instantiate the document.
$document = new Document();

// Add a tag to the document.
$document->add(
	tag( 'div' )
);

// Add a tag with text content.
$document->add(
	tag( 'div' )
		->text( 'Hello world!' )
);

// Add a tag with attributes.
$document->add(
	tag( 'div' )
		->attr( 'id', 'my-id' )
		->attr( 'class', 'my-class' )
		->attr( 'style', 'margin-left:0px;margin-top:20px;' )
		->attr( 'onclick', 'myFunction()' )
);

// Add nested tags to the document.
$document->add(
	tag( 'ul' )
		->append( tag( 'li' )->text( 'Element 1' ) )
		->append( tag( 'li' )->text( 'Element 2' ) )
		->append( tag( 'li' )->text( 'Element 3' ) )
);

// Output the rendered document.
echo $document->view();
```

#### Output (Minified HTML)

```html
<div></div><div>Hello world!</div><div id="my-id" class="my-class" style="margin-left:0px;margin-top:20px;" onclick="myFunction()"></div><ul><li>Element 1</li><li>Element 2</li><li>Element 3</li></ul>
```

### Short Helper Syntax

Safer and faster syntax using dedicated tag helper functions:

```php
<?php

declare(strict_types=1);

// Declare the classes and functions to be used (alphabetical order).
use Comblock\Html\Document;
use function Comblock\Html\Helper\a;
use function Comblock\(\Html\Helper\div;\)
use function Comblock\Html\Helper\img;
use function Comblock\Html\Helper\li;
use function Comblock\Html\Helper\ul;

// Build the HTML document (each root node represents a component).
$document = new Document();

// Add a navigation list.
$document->add(
	ul()
		->style( 'margin', '10px' )
		->style( 'padding', '10px' )
		->append( li()->append( a( '/my/first/link.html', 'My first link' ) ) )
		->append( li()->append( a( '/my/second/link.html', 'My second link' ) ) )
		->append( li()->append( a( '/my/third/link.html', 'My third link' ) ) )
);

// Add an image grid.
$document->add(
	div()
		->id( 'my-gallery' )
		->css( 'row' )
		->append( img( '/my/gallery/image-1.jpg', 'My image 1' )->css( 'col-sm-3 img-fluid' ) )
		->append( img( '/my/gallery/image-2.jpg', 'My image 2' )->css( 'col-sm-3 img-fluid' ) )
		->append( img( '/my/gallery/image-3.jpg', 'My image 3' )->css( 'col-sm-3 img-fluid' ) )
);

// Output the rendered document.
echo $document->view();
```
#### Output (Minified HTML)

```html
<ul style="margin:10px;padding:10px;"><li><a href="/my/first/link.html" target="_self">My first link</a></li><li><a href="/my/second/link.html" target="_self">My second link</a></li><li><a href="/my/third/link.html" target="_self">My third link</a></li></ul><div id="my-gallery" class="row"><img src="/my/gallery/image-1.jpg" alt="My image 1" class="col-sm-3 img-fluid"><img src="/my/gallery/image-2.jpg" alt="My image 2" class="col-sm-3 img-fluid"><img src="/my/gallery/image-3.jpg" alt="My image 3" class="col-sm-3 img-fluid"></div>
```

### Optional HTML Sanitization

Pass an allowed HTML tags array to `view()` to filter the rendered output through WordPress `wp_kses()`:

```php
<?php

declare(strict_types=1);

use Comblock\Html\Document;
use function Comblock\(\Html\Helper\div;\)
use function Comblock\Html\Helper\p;

$document = new Document();

$document->add(
	div()
		->id( 'content' )
		->append( p( 'Safe text content' ) )
);

$allowed_html = [
	'div' => [ 'id' => true ],
	'p'   => [],
];

echo document->view( allowed_html );
```

## Available Attributes

All fluent attribute helper methods provided by `Comblock\Html\Traits\AttributeTrait`:

```php
<?php

declare(strict_types=1);

namespace Comblock\Html\Traits;

trait AttributeTrait {
	public function action( string $action ): self {}
	public function alt( string $alt ): self {}
	public function attr( string $name, string value, bool escape = true ): self {}
	public function clear_attributes(): self {}
	public function concat( string $name, string value, bool escape = true ): self {}
	public function css( string $css ): self {}
	public function for( string $for_id ): self {}
	public function height( int $height ): self {}
	public function href( string $href ): self {}
	public function id( string $id ): self {}
	public function lang( string $lang ): self {}
	public function name( string $name ): self {}
	public function onclick( string $js ): self {}
	public function placeholder( string $placeholder ): self {}
	public function remove_attribute( string $name ): self {}
	public function src( string $src ): self {}
	public function style( string property, string value ): self {}
	public function target( string $target ): self {}
	public function title( string $title ): self {}
	public function type( string $type ): self {}
	public function value( string $value ): self {}
	public function width( int $width ): self {}
}
```

## Tag List

List of built-in helper functions implemented to improve productivity. If you need a tag not included in this list, use `Comblock\Html\Helper\tag()` to generate any custom `HTML` element.

### Helper Function Signatures

```php
<?php

declare(strict_types=1);

namespace Comblock\Html\Helper;

use Comblock\Html\Dom;

function tag( string $tag ): Dom {}
function a( string $href, string label, string target = '_self' ): Dom {}
function checkbox( string name, string value = '' ): Dom {}
function div(): Dom {}
function fieldset(): Dom {}
function figcaption(): Dom {}
function figure(): Dom {}
function form( string action, string method = 'post' ): Dom {}
function img( string src, string alt = '' ): Dom {}
function input( string $name, string type, string value = '' ): Dom {}
function label( string $for_id ): Dom {}
function legend(): Dom {}
function li(): Dom {}
function ol(): Dom {}
function option( string value, string label ): Dom {}
function p( string $text = '' ): Dom {}
function password( string $name, string value = '', string placeholder = '' ): Dom {}
function radio( string name, string value = '' ): Dom {}
function reset( string $label ): Dom {}
function select( string $name ): Dom {}
function submit( string $label ): Dom {}
function textarea( string $name, string placeholder, string content = '' ): Dom {}
function ul(): Dom {}
```

### Namespace Imports

Remember to import the helper functions from the `Comblock\Html\Helper` namespace before using them:

```php
<?php

declare(strict_types=1);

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
```
