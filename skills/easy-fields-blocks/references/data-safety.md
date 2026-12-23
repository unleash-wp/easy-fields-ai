# Keep the content safe

Values live in post content (block fields), post meta (post fields) and options (options pages). A definition decides what is read and what the editor writes back. A careless change does not touch the database at once, it loses the value at the next save.

**Before a risky change:** say what can be lost, ask for a yes, and ask for a current backup (database). Run `wp easy-fields check --content` before and after; it only reads. It names stored values a definition no longer accepts, and block values no field defines. It skips blocks whose fields are all plain `string`, `integer`, `number` or `boolean`. A clean result says nothing about them, search the post content for the old name.

## What happens to a stored value

| Change | Page (render) | Editor on the next save | Verdict |
|---|---|---|---|
| Label, help, order, tab, `edit_mode` | unchanged | unchanged | safe |
| New field | default or empty | stored when changed | safe |
| `string` to `textarea`, `select` that holds every used value, `link` | kept | kept | safe |
| `boolean` to `true_false` | kept | kept | safe |
| Field renamed | the new name is empty; the old value is still in the block | **old value dropped** | recipe 1 |
| Field removed | gone from your output | **value dropped** from the block; post meta and options stay in the database | recipe 2 |
| `string` to `integer`, `image`; `link` with title to plain `link` | empty, or the default | **value dropped** | recipe 3 |
| Choice removed from `select`, `radio`, `button_group`, `checkbox` | empty, or the default | **value dropped** | recipe 4 |
| `select` to `multiple` | empty list | **value dropped** | recipe 3 |
| `maxlength` lowered | a longer value reads as `''` or the default, whole, not cut | stays in the block until edited | recipe 4 |
| `default` changed | every block that never stored the value shows the new one | the same | ask first |
| `required` added | unchanged | saving is blocked until the field is filled | ask first |
| Block renamed | the old blocks show nothing | the old blocks are unknown | do not |
| Post type, `post_id` of an options page, field key of meta or options | old values are not read | old values stay under the old key | recipe 1 |

Post fields and options differ from block fields: the old row stays in the database until something writes the key. But a write does: `update_post_meta()` with a value the field refuses stores `''` over a good value for `integer`, `select`, `image` and other types. `email`, `url` and `tel` keep the old value. So an import or script must send valid values.

## Recipes

1. **Rename.** Do not. Change the `label` instead. If the name must change, keep the old field, add the new one, and read `new ?: old` in the render. Move values with a reviewed one-off script on a copy of the site, then remove the old field only after `check --content` is clean and, for a block with only plain fields, a search of the post content no longer finds the old name.
2. **Remove.** Take it out of the output first and leave the definition in place. Remove the definition only when the user says the values may go.
3. **Change the type.** Add a new field under a new name. Keep the old one and fall back to it until editors have filled the new one.
4. **Remove a choice or tighten a limit.** Keep the old choice, or first change the stored values, then remove it. `check --content` lists who still holds it, except in blocks with only plain fields: search those.

## Without Easy Fields

- Block attributes, post meta and options stay in the database.
What happens to block fields depends on whether the editor still knows the block. It writes the values it knows, as soon as any block of the post is edited and the post is saved.

| The block | On the page | Save in the editor |
|---|---|---|
| `register_block_type()` in PHP without your own `autoRegister`, or a folder block | what your guarded render prints; a folder block prints nothing | **kept**: the editor does not know the block and leaves it as it is |
| Your own `autoRegister`, fields only through `easy_fields`, the post saved once with Easy Fields 1.0.1 or newer | your output without them | **kept**: the copy in `metadata` brings them back |
| The same, last saved with 1.0.0 | your output without them | **values dropped** |
| Your own `autoRegister` and the filter from [existing-blocks.md](existing-blocks.md) | your output without them | **kept** |
| Fields added with `easy_fields_extend_block()` | as before, without them | kept: the copy in `metadata` brings them back |

- The copy is made when the post is saved. After the update to 1.0.1 save such posts once before you switch the plugin off.
- Post meta written while the plugin is off is stored as sent, with no cleaning.

## Before the user saves in the editor

After a change of definitions, a post that is opened shows only what the definitions know. Saving writes exactly that. If something is missing on screen that should be there, close without saving and fix the definition.
