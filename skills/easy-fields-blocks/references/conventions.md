# One way to build

Two assistants, or the same one next week, build blocks that look as if one person wrote them. Read this before the first new block of a project.

**What the project has comes first.** Read two or three of its blocks. If they agree on names, folders or CSS, follow them, also where this page says something else. Rename nothing: the name of a field is the key of its stored value.

## Names of fields

| For | Name | Type |
|---|---|---|
| The main line | `title` | `string` |
| Running text | `text` | `textarea`, or `wysiwyg` when it needs links or lists |
| The picture | `image` | `image` |
| The link or button | `link` | `link` with `'with_title' => true`; without it only when another field is the text of the link |
| A second one of these | `link_second`, `image_second` | the same |
| A switch | `show_<what>` | `true_false` |
| How it looks | `look` | `button_group` |

Other content gets a plain noun: `price`, `opens`, `quote`. English, lower case, words joined by `_`, no name of the block in front.

A block is named after what it shows: `hero`, `person`, `faq`, `quote`, `contact`, `hours`, `price`.

## Output of a link

A value with `'html' => true` is escaped, print it as it is. A link that needs a class of its own is read as an array:

```php
$acme_link = (array) easy_fields_get( 'link', $block, array( 'format' => 'array' ) );
$acme_url  = esc_url( (string) ( $acme_link['url'] ?? '' ) );
$acme_text = (string) ( $acme_link['title'] ?? '' );
if ( '' !== $acme_url && '' !== $acme_text ) {
	printf(
		'<a class="acme-card__link wp-element-button" href="%1$s"%2$s>%3$s</a>',
		$acme_url,
		'_blank' === ( $acme_link['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : '',
		esc_html( $acme_text )
	);
}
```

## Order

Content, picture, link, look: in every block. Up to six fields stand in one list. With more, use tabs with these names, and leave out the ones you do not need: `tab_content`, `tab_image`, `tab_link`, `tab_display`.

Each field has a `label`. A `help` is one sentence and says what the label cannot. A field appears only when it has an effect: use `conditions`.

## Where editors fill them

Decide once for the project, not per block. Take the first line that fits:

1. Any block has a picture or a link: `inline` for all
2. The blocks hold only texts: `live` for all. It takes effect once a block has a `textarea` or `wysiwyg`; a block with nothing but `string`, `integer`, `number` or `boolean` ignores `edit_mode` and shows its fields in the sidebar
3. A block without content of its own, only one to three settings, such as a list of posts: `sidebar`, also beside the others

Fields of a post stay in the sidebar.

## Looks, not design settings

Editors choose between finished looks, never single values. No fields for spacing, font size, width or CSS, and a color only when the user asks for it.

```php
'look' => array(
	'type'    => 'button_group',
	'label'   => 'Look',
	'choices' => array( 'light' => 'Light', 'dark' => 'Dark' ),
	'default' => 'light',
),
```

Two to four choices, named by what people see. The output adds one class, `acme-card--dark`, and the CSS of the theme says what it means. No second look needed? Leave the field out.

## Files and CSS

- One way per project: all new blocks in `blocks/<slug>/`, or all with `register_block_type()`. Do not mix.
- One output per file.
- CSS classes: `acme-card`, `acme-card__title`, `acme-card--dark`. The prefix is that of the theme or plugin, the same for functions.
- What two blocks need, each has in its own folder. A few repeated lines are better than a block that breaks when it moves.
- One block shows one thing: one person, one question. Several stand in a core Group. A question that opens is `<details>` with `<summary>`, no script.
- `title` prints as `h2`. A block at the top of a page prints `h1` only when the template shows no page title.
- Labels are in the language of the people who edit the site. In a theme for others they are English and inside `__()`.
- Every block has a `title`, one sentence of `description`, an `icon` and an `example`.

## A block you can move

Copy the folder to another theme and the block works there, in the colors and type of that theme.

- Everything the block needs is in its folder: `block.php`, `render.php`, `style.css`, `view.js` if it moves, and the `.scss` source beside its `.css` if the project uses Sass. Name the files in `block.php`: `'style' => 'file:./style.css'`, `'view_script_module' => 'file:./view.js'`.
- **Only `block.php` reads `file:` paths.** With your own `register_block_type( 'acme/card', array( ... ) )` WordPress ignores them without a word. There register the files on `init` before the block and pass their names. The files stay in the folder of the block all the same. `view.asset.php` is not read on this way, so name the import yourself:

  ```php
  wp_register_style( 'acme-card', get_theme_file_uri( 'blocks/card/style.css' ), array(), '1.0.0' );
  wp_register_script_module( 'acme/card', get_theme_file_uri( 'blocks/card/view.js' ), array( '@wordpress/interactivity' ), '1.0.0' );
  // In the args of the block:
  'style_handles'          => array( 'acme-card' ),
  'view_script_module_ids' => array( 'acme/card' ),
  ```

- Never put the CSS or JavaScript of a block into the files of the theme. The theme holds only what every page needs: presets, base styles, header and footer.
- Movement and state on the page use the Interactivity API of WordPress: `'supports' => array( 'interactivity' => true )` and `data-wp-*` attributes in `render.php`. `view.js` imports `@wordpress/interactivity`; without a build step name that import in `view.asset.php` beside it, or the browser does not find it:

  ```php
  <?php return array( 'dependencies' => array( '@wordpress/interactivity' ), 'version' => '1.0.0' );
  ```

  Raise `version` with every change of `view.js`, or browsers keep the old file. The outer element names the store, without it every other `data-wp-*` does nothing:

  ```html
  <div data-wp-interactive="acme/card" data-wp-context='{"open":false}'>
  	<button data-wp-on--click="actions.toggle" data-wp-bind--aria-expanded="context.open">More</button>
  	<div data-wp-bind--hidden="!context.open">The rest of the text</div>
  </div>
  ```

  ```js
  import { store, getContext } from '@wordpress/interactivity';
  store( 'acme/card', { actions: { toggle() { const context = getContext(); context.open = ! context.open; } } } );
  ```

- `render.php` prints the finished first state, so the block is right before the script runs and without it. What CSS can do alone needs no script.
- The Sass source of a block uses no file outside its folder, or it cannot be compiled after a move. No function of the theme without `function_exists()`.
- Colors, sizes and spacing come from the presets of the theme, always with a fallback: `var(--wp--preset--color--accent-1, currentColor)`, `var(--wp--preset--spacing--40, 1.5rem)`. No hex values.
- A theme without presets: say so and offer to add them. Until the user agrees, the fallbacks carry the block, and `theme.json` stays as it is.
- In a new theme name the presets as the default themes of WordPress do: colors `base`, `contrast`, `accent-1` to `accent-6`; spacing `20` to `80`; font sizes `small`, `medium`, `large`, `x-large`, `xx-large`. Only then do blocks fit from one theme to the next.
- Space between the parts of a block comes from `gap` on their container, a grid or a flex column, with a spacing preset. The parts have `margin: 0`, so an empty field leaves no hole. Under a very large heading look at the letters that reach down, such as g and p: they must not come close to the next line.
- Layout answers to the width of the block, not of the screen: container queries, or a grid with `repeat(auto-fit, minmax(min(100%, 16rem), 1fr))`.
- For rows and columns of blocks use the Grid of the core Group block. Do not build a grid block.

## Leave a note for the next one

Write the decisions into the `README.md` of the theme or plugin, under `## How blocks are built here`: prefix, place of the files, edit mode, names that differ from this page, and the looks. Five to ten lines. It belongs to the work, do not wait to be asked. Only before you change a README that exists, show the user the lines. Next time, read it first.
