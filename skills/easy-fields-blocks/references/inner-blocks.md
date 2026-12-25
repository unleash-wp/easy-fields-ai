# A block with fields that holds other blocks

`'inner_blocks'` in the block arguments, beside `easy_fields`. Editors fill the fields as always and put blocks where your output prints `$content`. It needs no JavaScript and works in `register_block_type()` and in `block.php`.

Take it for a frame around free content, such as a section with a heading and boxes, or for a list of your own small blocks. When the design must not change, one block with fixed fields stays the better way.

`blocks/boxes/block.php`

```php
<?php
return array(
	'name'         => 'acme/boxes',
	'title'        => 'Boxes',
	'description'  => 'A heading and a row of boxes.',
	'category'     => 'design',
	'icon'         => 'grid-view',
	'example'      => array( 'attributes' => array( 'title' => 'What we do' ) ),
	'easy_fields'  => array(
		'title' => array( 'type' => 'string', 'label' => 'Title' ),
	),
	'inner_blocks' => array(
		'allowed_blocks' => array( 'core/group' ),
		'template'       => array(
			array( 'core/group', array(), array( array( 'core/paragraph', array( 'placeholder' => 'Text' ) ) ) ),
		),
	),
);
```

`blocks/boxes/render.php`

```php
<?php
defined( 'ABSPATH' ) || exit;

$acme_title = (string) easy_fields_get( 'title', $block );
?>
<section <?php echo get_block_wrapper_attributes(); ?>>
	<?php if ( '' !== $acme_title ) : ?>
		<h2><?php echo esc_html( $acme_title ); ?></h2>
	<?php endif; ?>
	<div class="acme-boxes"><?php echo $content; ?></div>
</section>
```

- `'inner_blocks' => true` allows every block and starts empty. The array takes `allowed_blocks`, `template` and `template_lock`, with the names and values of WordPress.
- Print `$content` once, as it is and alone in its element. WordPress has rendered and checked it. The element holds the blocks in the editor too, so its grid or flex styles look the same there. Never put it into a `<p>` or a table.
- The fields stay where `edit_mode` puts them.
- **A locked template can lose content.** With `'template_lock' => 'all'` or `'contentOnly'`, a template that you shorten or reorder later replaces the blocks that no longer fit, with their text, as soon as a page is opened in the editor and saved.
- **Never take `inner_blocks` away from a block in use,** and never set `autoRegister` yourself on such a block. Otherwise a later save in the editor drops the inner blocks.
- `easy-fields/build-page` takes the blocks in `inner` and refuses one that `allowed_blocks` does not name. `easy-fields/set-block-values` changes the fields and leaves the inner blocks as they are.

## Two fixed columns

Only when the user asks for such a block. Otherwise the Grid or Columns of WordPress do this.

`blocks/two-columns/block.php`

```php
<?php
return array(
	'name'         => 'acme/two-columns',
	'title'        => 'Two columns',
	'description'  => 'Two columns on a background color.',
	'category'     => 'design',
	'icon'         => 'columns',
	'example'      => array( 'attributes' => array( 'background' => 'var:preset|color|base' ) ),
	'supports'     => array( 'align' => array( 'wide', 'full' ) ),
	'style'        => 'file:./style.css',
	'easy_fields'  => array(
		'background' => array( 'type' => 'color', 'label' => 'Background' ),
	),
	'inner_blocks' => array(
		'allowed_blocks' => array( 'core/group' ),
		'template_lock'  => 'insert',
		'template'       => array(
			array( 'core/group', array( 'templateLock' => false ), array( array( 'core/paragraph', array( 'placeholder' => 'First column' ) ) ) ),
			array( 'core/group', array( 'templateLock' => false ), array( array( 'core/paragraph', array( 'placeholder' => 'Second column' ) ) ) ),
		),
	),
);
```

`blocks/two-columns/render.php`

```php
<?php
defined( 'ABSPATH' ) || exit;

$acme_background = (string) easy_fields_get( 'background', $block );
$acme_color      = function_exists( 'acme_text_color' ) ? acme_text_color( $acme_background ) : '';
$acme_style      = '' === $acme_color ? '' : 'background-color:' . $acme_background . ';color:' . $acme_color;
?>
<section <?php echo get_block_wrapper_attributes( array( 'style' => $acme_style ) ); ?>>
	<div class="acme-two-columns"><?php echo $content; ?></div>
</section>
```

`blocks/two-columns/style.css`

```css
.wp-block-acme-two-columns {
	padding: var(--wp--preset--spacing--50, 2rem);
}

.acme-two-columns {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(min(100%, 16rem), 1fr));
	gap: var(--wp--preset--spacing--40, 1.5rem);
}
```

- `'insert'` keeps the number of columns: editors can swap the two, but not add one, and Delete is not offered. It is a guard against mistakes, not a lock with a key: with **Unlock** in the menu of a column an editor can release it and then delete it. WordPress hides that menu entry when the filter `block_editor_settings_all` sets `canLockBlocks` to `false`, but then for every block in the editor, so ask the user first. It never replaces content when the template changes later, `'all'` does.
- `'templateLock' => false` on each Group opens the column again. Without it the lock also holds inside, and nobody could add a second paragraph.
- `supports.align` puts wide and full width into the toolbar, and `get_block_wrapper_attributes()` prints the class.
- `acme_text_color()` is the function from [conventions.md](conventions.md), under the colors.
- The lock holds in the editor only. With `easy-fields/build-page` send exactly two Groups.
