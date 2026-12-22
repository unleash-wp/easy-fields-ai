# Options pages

An admin page with fields, stored as options. Register the page first, then its fields, both on `init`, in `functions.php` or a plugin of your own.

```php
add_action(
	'init',
	static function () {
		if ( ! function_exists( 'easy_fields_register_options_page' ) ) {
			return;
		}
		easy_fields_register_options_page(
			array(
				'menu_slug'  => 'site-settings',
				'page_title' => 'Site settings',
			)
		);
		easy_fields_register_options_fields(
			'site-settings',
			array(
				'phone' => array( 'type' => 'tel', 'label' => 'Phone' ),
				'logo'  => array( 'type' => 'image', 'label' => 'Logo' ),
			)
		);
	}
);
```

- `menu_slug` takes letters, digits, `_` and `-`. The page needs `manage_options` unless you set another `capability`.
- Also possible: `menu_title`, `parent_slug`, `icon_url`, `position`, `post_id`, `autoload`.
- Values are stored as `<post_id>_<field>`. The default `post_id` is `options`, so `phone` is `options_phone`.

Read where you print, and escape:

```php
if ( function_exists( 'easy_fields_get_option' ) ) {
	echo esc_html( (string) easy_fields_get_option( 'phone' ) );
}
```

A page with another `post_id`: `easy_fields_get_option( 'phone', 'footer' )`.
