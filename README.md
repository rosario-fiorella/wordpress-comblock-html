# wordpress-comblock-html

Comblock HTML is a WordPress plugin that provides functionality to write safe and controlled HTML code, increasing developer productivity. Escaping is performed internally by leveraging WordPress core escaping functions and PHP's `DOMDocument` class to validate HTML markup during compilation.

Use the HTML builder to create page templates in your theme or implement admin pages in your plugins.

## Table of Contents

- [Usage Examples](#usage-examples)
  - [Basic Syntax](#basic-syntax)
  - [Short Helper Syntax](#short-helper-syntax)
- [Available Attributes](#available-attributes)
- [Tag List](#tag-list)
  - [Helper Function Signatures](#helper-function-signatures)
  - [Namespace Imports](#namespace-imports)

## Usage Examples

### Basic Syntax

```php
<?php

declare(strict_types=1);

// Declare the functions to be used.
use function Comblock_Html_Helper\tag;

// Instantiate the document.
$document = new Comblock_Html_Document();

// Add a tag to the document.
$document->add(
	tag( 'div' )
);

// Add a tag with text content.
$document->add(
	tag( 'div' )
		->text( 'hello world!' )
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
		->append( tag( 'li' )->text( 'element 1' ) )
		->append( tag( 'li' )->text( 'element 2' ) )
		->append( tag( 'li' )->text( 'element 3' ) )
);

// Output the rendered document.
echo $document->view();
```

#### Output (Minified HTML)

```html
<div></div><div>hello world!</div><div id="my-id" class="my-class" style="margin-left:0px;margin-top:20px;" onclick="myFunction()"></div><ul><li>element 1</li><li>element 2</li><li>element 3</li></ul>
```

### Short Helper Syntax

Safer and faster syntax using dedicated tag helper functions:

```php
<?php

declare(strict_types=1);

// Declare the functions to be used (alphabetical order).
use function Comblock_Html_Helper\a;
use function Comblock_Html_Helper\(\div;\)
use function Comblock_Html_Helper\img;
use function Comblock_Html_Helper\li;
use function Comblock_Html_Helper\ul;

// Build the HTML document (each root node represents a component).
$document = new Comblock_Html_Document();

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
<ul style="margin:10px;padding:10px;"><li><a href="/my/first/link.html" target="_self">My first link</a></li><li><a href="/my/second/link.html" target="_self">My second link</a></li><li><a href="/my/third/link.html" target="_self">My third link</a></li></ul><div id="my-gallery" class=" row"><img src="/my/gallery/image-1.jpg" alt="My image 1" class=" col-sm-3 img-fluid"><img src="/my/gallery/image-2.jpg" alt="My image 2" class=" col-sm-3 img-fluid"><img src="/my/gallery/image-3.jpg" alt="My image 3" class=" col-sm-3 img-fluid"></div>
```

## Available Attributes

All fluent attribute helper methods provided by `Comblock_Html_Attribute`:

```php
<?php

declare(strict_types=1);

trait Comblock_Html_Attribute {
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

List of built-in helper functions implemented to improve productivity. If you need a tag not included in this list, use `Comblock_Html_Helper\tag()` to generate any custom `HTML` element.

### Helper Function Signatures

```php
<?php

declare(strict_types=1);

namespace Comblock_Html_Helper;

use Comblock_Html_Dom;

function tag( string $tag ): Comblock_Html_Dom {}
function a( string $href, string label, string target = '_self' ): Comblock_Html_Dom {}
function div(): Comblock_Html_Dom {}
function p( string $text = '' ): Comblock_Html_Dom {}
function img( string src, string alt = '' ): Comblock_Html_Dom {}
function figcaption(): Comblock_Html_Dom {}
function figure(): Comblock_Html_Dom {}
function ul(): Comblock_Html_Dom {}
function ol(): Comblock_Html_Dom {}
function li(): Comblock_Html_Dom {}
function form( string action, string method = 'post' ): Comblock_Html_Dom {}
function fieldset(): Comblock_Html_Dom {}
function legend(): Comblock_Html_Dom {}
function label( string $for_id ): Comblock_Html_Dom {}
function input( string $name, string type, string value = '' ): Comblock_Html_Dom {}
function checkbox( string name, string value = '' ): Comblock_Html_Dom {}
function radio( string name, string value = '' ): Comblock_Html_Dom {}
function password( string $name, string value = '', string placeholder = '' ): Comblock_Html_Dom {}
function textarea( string $name, string placeholder, string content = '' ): Comblock_Html_Dom {}
function select( string $name ): Comblock_Html_Dom {}
function option( string value, string label ): Comblock_Html_Dom {}
function reset( string $label ): Comblock_Html_Dom {}
function submit( string $label ): Comblock_Html_Dom {}
```

### Namespace Imports

Remember to import the helper functions from the `Comblock_Html_Helper` namespace before using them:

```php
<?php

declare(strict_types=1);

use function Comblock_Html_Helper\a;
use function Comblock_Html_Helper\checkbox;
use function Comblock_Html_Helper\(\div;\)
use function Comblock_Html_Helper\fieldset;
use function Comblock_Html_Helper\figcaption;
use function Comblock_Html_Helper\figure;
use function Comblock_Html_Helper\form;
use function Comblock_Html_Helper\img;
use function Comblock_Html_Helper\input;
use function Comblock_Html_Helper\label;
use function Comblock_Html_Helper\legend;
use function Comblock_Html_Helper\li;
use function Comblock_Html_Helper\ol;
use function Comblock_Html_Helper\option;
use function Comblock_Html_Helper\p;
use function Comblock_Html_Helper\password;
use function Comblock_Html_Helper\radio;
use function Comblock_Html_Helper\reset;
use function Comblock_Html_Helper\select;
use function Comblock_Html_Helper\submit;
use function Comblock_Html_Helper\tag;
use function Comblock_Html_Helper\textarea;
use function Comblock_Html_Helper\ul;
```
