# Without a connection: the abilities over WP-CLI

For a website on the user's own computer, when you have a terminal in its folder and no `easy-fields/` abilities. Never for a live or a remote site: set up the connection of [connect.md](connect.md) there.

Check this first. Run `wp option get home` and go on only when the host is `localhost` or `127.0.0.1`, or ends in `.local` or `.test`. Stop too when `wp-cli.yml` names `ssh` or an alias.

The rules of the skill stay: show the plan first, build drafts, publish nothing, and leave the start page to the user. Activate a theme only on a local website and after a yes. Ask before each call that changes a published page or the menu.

Save this as `ability.php` in a temporary folder outside the website:

```php
<?php
// wp eval-file ability.php <name> [input.json] --user=<ID>
$ability = wp_get_ability( 'easy-fields/' . $args[0] );
if ( ! $ability ) {
	WP_CLI::error( 'No such ability.' );
}
$input = isset( $args[1] ) ? json_decode( file_get_contents( $args[1] ), true, 512, JSON_THROW_ON_ERROR ) : null;
// "data": "@<path of the picture>" sends the file, as import-media takes it.
if ( isset( $input['data'] ) && str_starts_with( $input['data'], '@' ) ) {
	$input['data'] = base64_encode( file_get_contents( substr( $input['data'], 1 ) ) );
}
$result = null === $input ? $ability->execute() : $ability->execute( $input );
if ( is_wp_error( $result ) ) {
	WP_CLI::error( $result->get_error_message() . ' ' . wp_json_encode( $result->get_error_data() ) );
}
echo wp_json_encode( $result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ), "\n";
```

For the plan of a starter theme, write its full name into the file instead: `wp_get_ability( 'uwp-shaderbit/get-site-plan' )` or `wp_get_ability( 'uwp-kerbit/get-site-plan' )`.

```bash
wp user list --fields=ID,roles
wp eval-file /path/to/ability.php describe-site --user=<ID>
wp eval-file /path/to/ability.php build-page page.json --user=<ID>
```

- The input is the same JSON as over a connection. Put it in a file. An ability without input takes no file.
- `--user` decides what is allowed. Take a user with the role Editor. The menu and some checks need an Administrator: ask before you use one. Without `--user` hardly any call works.
- A picture from the computer: `{ "data": "@<path of the picture>", "filename": "<its file name>", "alt": "..." }` for `import-media`. Only a picture the user named for this website, because it is public at once. Never another file of the computer.
- The order of the calls and an example of each are in [abilities.md](abilities.md). Set no field, block or option with `wp post update`, `wp option update` or SQL: these skip the checks.
- `build-page` sets the excerpt, the featured image and the terms of a new post. For a post that exists and keeps its content, use `wp post update <ID> --post_excerpt="..."`, `wp post meta update <ID> _thumbnail_id <media ID>` and `wp post term set <ID> <taxonomy> <term>`. Only on a local website, and show the user first what changes.
