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

## Field groups made in the admin

In the menu **Easy Fields** an administrator makes groups of post fields without code. They are the same post meta, and `easy_fields_get()` reads them the same way. Take this way when you have no files, or when the user wants to change the fields later without code. Keep fields that a theme or plugin needs in its files, so they move with it.

| Ability (administrators only) | What it does |
|---|---|
| `easy-fields/list-field-groups` | the groups with their fields, and the field and post types a group can use. Call it first. Groups from code are not in it, `easy-fields/list-fields` has them all |
| `easy-fields/save-field-group` | makes a group, or changes the one whose `id` you send |
| `easy-fields/trash-field-group` | moves a group to the Trash. Its values disappear from the live site at once, but stay in the database |
| `easy-fields/restore-field-group` | brings it back, and the values show again |

```json
{
  "title": "Event details",
  "post_types": [ "post" ],
  "position": "sidebar",
  "fields": [
    { "name": "event_date", "label": "Date", "type": "date_picker" },
    { "name": "event_note", "label": "Note for the team", "type": "string", "public": false }
  ],
  "dry_run": true
}
```

- **Who can read it:** a new text, number, link or choice field starts with `"public": true`, so anyone can read its value over the REST API once the post is published, even behind a post password. Send `"public": false` for everything that is not meant for visitors. In the admin this is the switch **Internal**.
- `fields` replaces the whole list. Send every field that should stay, with its `name`. A field you leave out is gone from the editor, and `easy_fields_get()` and connected blocks no longer give its value, so it disappears from the live site at once. The value stays in the database and shows again when the field is back under the same `name`.
- **Before you leave out a field or move a group to the Trash,** say which values will disappear from the site and get a yes for exactly that.
- The `name` is the key of the stored value and never changes. The type changes only while the field has no content, or from `string` to `textarea`.
- `choices` is a list of lines: `"red : Dark red"` stores `red` and shows Dark red. Change later only the part after the colon.
- Send `dry_run` first, show the user the group and get a yes. `ignored` in the reply names what was not taken.
- When code already registers a field of that name, the one from code wins. Choose another name.
- The abilities are missing when a site hides the screen with the filter `easy_fields_show_screen`. Then the fields come from code: leave it so.

A paragraph or heading shows a text, number or choice field of the post without code: in the block settings, open the options next to **Attributes**, choose **content** and connect the field. With a field that is not public, visitors see only the text typed into that block. Pictures, dates, colors and the other types are printed by the theme.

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
