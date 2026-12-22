---
name: easy-fields-blocks
description: Use when writing or changing WordPress blocks, post fields or options pages in PHP for a site that uses the Easy Fields plugin, or when code contains easy_fields, easy_fields_get(), blocks/<slug>/block.php or wp easy-fields check.
license: GPL-2.0-or-later
---

# Blocks and fields with Easy Fields

> Core PHP-only blocks with real field types: no build step, no data format of its own, and a site that tells the assistant whether the block is right.

Requires WordPress 7.2+ and PHP 8.1+. Values are core block attributes; Easy Fields adds field controls and checks.

## A block is a folder

```
<theme>/blocks/<slug>/block.php   returns the block args with `easy_fields`
<theme>/blocks/<slug>/render.php  renders with core's $attributes, $content, $block
```

- Put it in the active theme (a child theme wins). For a plugin add the folder: `add_filter( 'easy_fields_block_folders', fn( $dirs ) => array_merge( $dirs, array( __DIR__ . '/blocks' ) ) );`
- Set `name` (`acme/card`), else the namespace is the parent theme's folder.
- `return` the array last: not in both branches of an `if`, no function after it. Else nothing loads.
- No `block.json` or `register_block_type()`: the folder registers it.
- CSS of one block: `'style' => 'file:./style.css'`. Sizes in rem, colors as `var(--wp--preset--color--<slug>)`.
- Read a value with `easy_fields_get( '<field>', $block )`. Values are clean, not escaped.
- `easy_fields_get( '<field>', $block, array( 'html' => true ) )` gives the value escaped, ready to echo; `''` when empty. A `true_false` or `boolean` always gives `''` here: test it with `if`.
- Styling: `theme.json` and block `supports`; Easy Fields adds none. Before you write CSS, read `references/design.md` of the skill `easy-fields-website`, if it is there.
- `'edit_mode'`: where fields are filled, `sidebar` (default), `inline`, `panel` or `live` (in the preview).
- `'extends' => 'core/button'` adds fields to other blocks. A copy in the block's metadata keeps each value through an edit without Easy Fields.

## The field array

`easy_fields` maps each field name to `array( 'type' => ..., 'label' => ... )` plus `default`, `help`, `required` (locks saving), `conditions` and the type's options. `validate` works on post fields and options pages only, not on blocks.

| Type | `easy_fields_get()` gives | Options |
|---|---|---|
| `string`, `integer`, `number`, `boolean` | the value (core control) | `enum` |
| `textarea` | text with line breaks; `'html' => true` gives it escaped, with `new_lines` applied | `rows`, `maxlength`, `new_lines` (`''`, `'br'` or `'wpautop'`) |
| `wysiwyg` | HTML through `wp_kses_post()`; `'html' => true` gives it formatted | `tabs`, `toolbar`, `media_upload` |
| `true_false` | `true` or `false` | `message` |
| `select`, `radio`, `button_group` | the value; `'html' => true` gives the escaped label | `choices` (`value => label`), `multiple` (select) |
| `checkbox` | list of values; `'html' => true` gives the escaped labels joined by `, ` | `choices` |
| `image` | `id`, `url`, `alt`, `width`, `height` or `null`; `'html' => true` gives the escaped `img` | `size`, `mime_types`, `alt_required` |
| `file` | `id`, `url`, `filename`, `mime` or `null` | `mime_types` |
| `link` | the URL or `null`; `'format' => 'array'` gives `url`, `title`, `target`; `'html' => true` gives the escaped link | `'with_title' => true` keeps text, new tab; `'appearance' => 'button'` |
| `color` | CSS color or `null`; `'html' => true` gives it escaped | |
| `date_picker`, `date_time_picker`, `time_picker` | `Y-m-d`, `Y-m-d H:i:s`, `H:i:s` or `null` | |
| `oembed` | the address, `''` when empty; `'html' => true` gives the embed, print it with `wp_kses( ..., easy_fields_printed_html() )` | `width`, `height` |
| `email`, `url`, `tel` | value or `null`; `'html' => true` gives a finished link with its text escaped, `''` when empty, print it with `wp_kses_post()`; `tel` with `'format' => 'number'` gives the number for your own `tel:` link | |
| `tab`, `accordion`, `message` | nothing, they group later fields | `label`, `message` |

The table names every type and its common options. `easy-fields/get-field-schema` gives all options. No connection to the site? Look them up in the folders `fields` and `library` of the installed plugin. If `easy-fields/list-field-types` names more types on this site, read them with `easy-fields/get-field-schema` before you use them. `text`, `toggle`, `date` and `conditional_logic` do not exist here: use `string`, `true_false`, `date_picker` and `conditions`.

**Rows that editors add and remove** (opening hours, team, prices): make one small block for one row and let editors insert it as often as they need inside a core Group or Columns block. A folder block takes no inner blocks.

Conditions hide a field in the editor: `'conditions' => array( array( array( 'field' => 'show', 'operator' => '==', 'value' => '1' ) ) )`. Outer list OR, inner AND. Operators: `==`, `!=`, `==empty`, `!=empty`, `==contains`, `>`, `<`. They do not guard output: check the value in `render.php` too.

## Check before you are done

1. `wp easy-fields check wp-content/themes/<theme>/blocks/<slug>` (site root) prints one line per problem, exit 0 when right. No path: all folders.
   It reads `render.php` too: unknown field names and unescaped values fail; an unread field is a notice.
   `--content` checks stored values against the fields (`easy-fields/check-content` over MCP, `manage_options`).
2. Over MCP (abilities, permission `edit_posts`):
   - `easy-fields/list-field-types` this site's types.
   - `easy-fields/get-field-schema` `{ "type": "image" }` options and an example.
   - `easy-fields/validate-definition` `{ "block": { "name": ..., "easy_fields": ... } }` the same check before writing.
   - `easy-fields/scaffold-block` `{ "name", "title", "edit_mode"?, "fields": [ { "name", "type", "label"? } ] }` a checked `block.php`, `render.php` and `style.css` as text.
   - `easy-fields/list-blocks` the blocks with fields.
   - `easy-fields/render-preview` `{ "block": "acme/card", "values": { ... } }` its HTML; CLI `wp easy-fields render <block> --attributes=<json>`.
3. Each problem has `path`, `code`, `message`, `hint`. Fix `path`, check again.

## Examples

`blocks/card/block.php`

```php
<?php
// Card: an image and a title that links.

return array(
	'name'        => 'acme/card',
	'title'       => 'Card',
	'category'    => 'design',
	'easy_fields' => array(
		'image' => array( 'type' => 'image', 'label' => 'Image', 'size' => 'medium' ),
		'title' => array( 'type' => 'string', 'label' => 'Title' ),
		'url'   => array( 'type' => 'link', 'label' => 'Link' ),
	),
);
```

`blocks/card/render.php`

```php
<?php
$acme_title = (string) easy_fields_get( 'title', $block );
$acme_url   = esc_url( (string) easy_fields_get( 'url', $block ) );
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<?php echo easy_fields_get( 'image', $block, array( 'html' => true ) ); ?>
	<?php if ( '' !== $acme_title ) : ?>
		<h3>
			<?php if ( '' !== $acme_url ) : ?>
				<a href="<?php echo $acme_url; ?>"><?php echo esc_html( $acme_title ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $acme_title ); ?>
			<?php endif; ?>
		</h3>
	<?php endif; ?>
</div>
```

`blocks/cta/block.php`

```php
<?php
// Call to action: the button link shows only while "Show button" is on.

$acme_when_on = array( array( array( 'field' => 'show_button', 'operator' => '==', 'value' => '1' ) ) );

return array(
	'name'        => 'acme/cta',
	'title'       => 'Call to action',
	'category'    => 'design',
	'easy_fields' => array(
		'heading'     => array( 'type' => 'string', 'label' => 'Heading' ),
		'show_button' => array( 'type' => 'true_false', 'label' => 'Show button' ),
		'button_url'  => array( 'type' => 'link', 'label' => 'Button link', 'with_title' => true, 'conditions' => $acme_when_on ),
	),
);
```

`blocks/cta/render.php`

```php
<?php
$acme_link = (array) easy_fields_get( 'button_url', $block, array( 'format' => 'array' ) );
$acme_text = (string) ( $acme_link['title'] ?? '' );
$acme_url  = esc_url( (string) ( $acme_link['url'] ?? '' ) );
$acme_tab  = '_blank' === ( $acme_link['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : '';
// Conditions only hide fields in the editor; switch and link text decide the output.
$acme_show = easy_fields_get( 'show_button', $block ) && '' !== $acme_text && '' !== $acme_url;
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<h2><?php echo esc_html( (string) easy_fields_get( 'heading', $block ) ); ?></h2>
	<?php if ( $acme_show ) : ?>
		<a class="wp-element-button" href="<?php echo $acme_url; ?>"<?php echo $acme_tab; ?>><?php echo esc_html( $acme_text ); ?></a>
	<?php endif; ?>
</div>
```

## Post fields

Post meta in the sidebar, same field array.

- A folder: `<theme>/fields/<post-type>/<field>/field.php` returns one field; folder name = meta key.
- In PHP: `easy_fields_register_group( '<post-type>', $fields, array( 'title' => ... ) )` on `init`.
- Read with `easy_fields_get( '<field>', $post )` (a `WP_Post` or its ID).
- A post type of your own needs `'show_in_rest' => true` and `editor` in `supports`, or the fields show nowhere.
- Check with `easy-fields/validate-definition` `{ "fields": { "<field>": { "type": ... } } }`.

`fields/post/acme_subtitle/field.php`

```php
<?php
// The folder fields/post/acme_subtitle names the post type and the field.

return array(
	'type'  => 'string',
	'label' => 'Subtitle',
);
```

`functions.php`

```php
<?php
// Post fields in PHP: a group in the post sidebar, stored as post meta.
// Without the plugin: skipped, saved meta stays.

add_action(
	'init',
	static function () {
		if ( ! function_exists( 'easy_fields_register_group' ) ) {
			return;
		}
		easy_fields_register_group(
			'post',
			array(
				'acme_source' => array( 'type' => 'link', 'label' => 'Source' ),
			),
			array( 'title' => 'Details' )
		);
	}
);
```

In a block theme, print them in a block: `'uses_context' => array( 'postId' )` and `'supports' => array( 'autoRegister' => true )` in `block.php`, `easy_fields_get( 'acme_subtitle', (int) ( $block->context['postId'] ?? 0 ) )` in `render.php`, and the block goes into `templates/single.html`. Without `autoRegister` the editor does not know a block that has no `easy_fields` of its own.

In a classic theme, inside `single.php`, where the post is printed:

```php
<?php
// Without the plugin the template prints the post without these fields.
$acme_has      = function_exists( 'easy_fields_get' );
$acme_subtitle = $acme_has ? (string) easy_fields_get( 'acme_subtitle', get_post() ) : '';
$acme_source   = $acme_has ? (array) easy_fields_get( 'acme_source', get_post(), array( 'format' => 'array' ) ) : array();
$acme_url      = esc_url( (string) ( $acme_source['url'] ?? '' ) );
?>
<?php if ( '' !== $acme_subtitle ) : ?>
	<p><?php echo esc_html( $acme_subtitle ); ?></p>
<?php endif; ?>
<?php if ( '' !== $acme_url ) : ?>
	<a href="<?php echo $acme_url; ?>"><?php echo esc_html( (string) ( $acme_source['title'] ?? '' ) ?: $acme_url ); ?></a>
<?php endif; ?>
```

## Sites in several languages

`'translate'` in a field says what a translation in Polylang does with the value: `translate` (own text), `copy` (the same in every language, kept in step), `copy-once` (copied when the translation is made, then on its own), `ignore` (never copied). Without it texts and links get their own value and everything else is `copy-once`. A new translation starts with a copy of the texts too. Leave the key out unless the user wants something else. On block fields it changes nothing in Polylang: each language has its own post with its own blocks.

`copy` on a field that already has values: the next save in one language replaces the values of the others. Ask first. Write no `wpml-config.xml`. WPML is not supported yet: say so. More for the user to read: [Multilingual sites](https://support.unleash-wp.com/en/guides/easy-fields/multilingual).

## Options pages

A settings page for values of the whole site, such as phone and address: [references/options-pages.md](references/options-pages.md).

## Rules

- Escape every value: `esc_html()` for text, `esc_attr()` in attributes, `esc_url()` in `href`. Print no link when `esc_url()` gives `''`.
- A `true_false` field reads `'1'` in conditions and `true` in PHP.
- Never name a field `lock`, `metadata`, `className`, `style` or `anchor`.
- `unknown_type` means the site has no such type: pick one from the table.
- Keep `render.php` working when every field is empty.
- Block and field files are PHP that runs on the server. Work on a local or staging copy, show the user the diff, and put nothing on a live site unless the user says yes to this change.
- Do not guess functions, types or options. What is not here is in the code of the installed plugin. Not there either? Say so. A handbook for people: https://support.unleash-wp.com/en/guides/easy-fields/introduction
- Write into a theme of the user's own or a child theme. An installed theme loses your files with its next update.
- Could not run the check? Say so, and give the user the command.

## No lock-in

- Values are core data: block attributes in the post content, post meta, options (named `<post_id>_<field>` after the options page's `post_id`). They stay without Easy Fields; core reads them with `parse_blocks()`, `get_post_meta()` and `get_option()`.
- A block registered with `register_block_type()` keeps rendering without the plugin when its render guards the call: `function_exists( 'easy_fields_get' ) ? easy_fields_get( 'title', $block ) : ( $attributes['title'] ?? '' )`.
- Folder blocks render nothing without Easy Fields.
