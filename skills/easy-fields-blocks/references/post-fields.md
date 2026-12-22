# Post fields

Post meta in the sidebar, same field array. The PHP way and the safety rules are in `SKILL.md`.

- `position`: `sidebar` (default) or `main`, below the content. `style`: `plain` (default), `panel` (own panel) or `rows` (core's rows in the sidebar). Set them in the group's arguments or `fields/<post-type>/group.php`.
- They are registered post meta: your own editor JavaScript reads and writes them with `useEntityProp( 'postType', type, 'meta' )` of `core-data`, see [functions.md](functions.md).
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

## Print them in a theme

In a block theme, print them in a block: `'uses_context' => array( 'postId' )` and `'supports' => array( 'autoRegister' => true )` in `block.php`, `easy_fields_get( 'acme_subtitle', (int) ( $block->context['postId'] ?? 0 ) )` in `render.php`, and the block goes into `templates/single.html`. In `render.php` return early when `post_password_required( $post_id )` is true. Without `autoRegister` the editor does not know a block that has no `easy_fields` of its own.

In a classic theme, inside `single.php`, where the post is printed:

```php
<?php
// Without the plugin the template prints the post without these fields.
$acme_has      = function_exists( 'easy_fields_get' ) && ! post_password_required();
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
