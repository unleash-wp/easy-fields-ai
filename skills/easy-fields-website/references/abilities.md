# The abilities and their order

Each ability is named `easy-fields/<name>`. This page has everything you need to call them, so do not ask the site for a guide. Use only names the site gave you. A wrong input comes back with the expected input and an example: change that. You see and change what the WordPress user behind the connection may.

## 1. Learn the site

- `describe-site`: the theme and its folder, post types with taxonomies and templates, field groups, options pages, menu locations, colors, gradients, image and spacing sizes, block styles.
- `list-blocks`: blocks with fields. `names` picks some.
- `list-field-types`: the field types of this site. `"detail": "full"` adds stored types and options. `get-field-schema`: one type in full, with an example.

## 2. Build a block

Only with access to the files, see the skill `easy-fields-blocks`.

- `validate-definition`: send `block` or `fields`, and fix each problem until `valid` is true.
- `scaffold-block`, `scaffold-fields`, `scaffold-options-page`, `scaffold-field-type`: give the files as text. The plugin writes no file. Save each one at its `target`, only then the block or field exists: blocks in `blocks/<name>/` of the theme, post fields in `fields/<post-type>/<field>/`.
- `render-preview`: the HTML of a block with your values.

## 3. Fill values

- `list-fields`: the field groups you may edit.
- `get-field-values`, `update-field-values`: one post. Only the keys you send change, `null` clears.
- The form of a value is `stored` in `list-field-types` with `"fields": [ "recipe" ]`. An image or file is a media ID. A link is an address, and with `with_title` an object with `url`, `title` and `opensInNewTab`. A type with rows takes a list of objects, one per row.
- `get-options-values`, `update-options-values`: one options page by its slug.
- With `"dry_run": true` an ability that writes only checks and stores nothing. `rejected` names what would not be saved.

## 4. Whole pages

- `build-page`: a page or post from fields and `blocks`. With `replace` and `version` it builds a page anew under its ID.
- `set-block-values`: one block by `block` and `position`, 1 is the first.
- `import-media`: gives the ID of a picture.
- `set-menu`: a menu with sub items.

## 5. Check the result

- `preview-page`: headings, links, buttons and images of one page.
- `check-content`: stored values against the fields of today. Go on with `after` until `next` is 0.
- `check-theme`: block folders without output, stylesheets no page loads, sizes and colors that belong into `theme.json`.
- `find-usage`: posts that hold a block or a field value.

## One call each

```
easy-fields/describe-site         {}
easy-fields/list-blocks           {}
easy-fields/list-field-types      { "detail": "names" }
easy-fields/get-field-schema      { "type": "image" }
easy-fields/validate-definition   { "fields": { "subtitle": { "type": "string" } } }
easy-fields/scaffold-block        { "name": "card", "title": "Card", "fields": [ { "name": "title", "type": "string" } ] }
easy-fields/scaffold-fields       { "post_type": "page", "fields": [ { "name": "subtitle", "type": "string" } ] }
easy-fields/scaffold-options-page { "menu_slug": "site-settings", "page_title": "Settings", "fields": [ { "name": "a", "type": "string" } ] }
easy-fields/scaffold-field-type   { "name": "acme/stars", "data_type": "integer" }
easy-fields/render-preview        { "block": "acme/card", "values": { "title": "Hello" } }
easy-fields/list-fields           { "post_type": "page" }
easy-fields/get-field-values      { "post_id": 12 }
easy-fields/update-field-values   { "post_id": 12, "values": { "subtitle": "Hello" } }
easy-fields/get-options-values    { "page": "site-settings" }
easy-fields/update-options-values { "page": "site-settings", "values": { "phone": "1234" } }
easy-fields/build-page            { "title": "About", "status": "draft", "blocks": [ { "name": "core/group", "inner": [ { "name": "core/heading", "values": { "content": "Hello" } } ] } ] }
easy-fields/set-block-values      { "post_id": 12, "block": "acme/card", "position": 1, "values": { "title": "Hello" } }
easy-fields/import-media          { "url": "https://example.org/a.jpg" }
easy-fields/set-menu              { "name": "Main", "items": [ { "title": "Home", "url": "/" } ] }
easy-fields/preview-page          { "post_id": 12 }
easy-fields/check-content         { "limit": 50 }
easy-fields/check-theme           {}
easy-fields/find-usage            { "block": "acme/card" }
```
