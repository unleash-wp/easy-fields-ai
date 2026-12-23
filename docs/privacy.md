# What the skills do and send

- The skills are text files and one small PHP script, which works out colors on your computer. The script writes no file and opens no connection. The skills collect no data and contain no passwords. Your assistant follows them and does the work with its own tools.
- `easy-fields-website` works through a connection that you set up in your assistant. With the setup in the skill, your assistant starts the npm package `@automattic/mcp-wordpress-remote`, which talks to your own site. You enter the address, user name and Application Password in the settings of your assistant, never in the chat. On a site on your own computer your assistant can use WP-CLI instead, as a user of your site.
- With your permission, your assistant creates drafts on your site, uploads pictures and changes texts and menus. A change to a published page is live at once, so the skill tells the assistant to show you the text and ask first.
- `easy-fields-blocks` writes block, field and template files (PHP, CSS, HTML and `theme.json`) into your theme folder. It lets your assistant run the commands `wp easy-fields check` and `wp easy-fields render` on your copy of the site.
- What your assistant reads on your site goes to the provider of your assistant.
- The skills send nothing to UnleashWP. The plugin Easy Fields itself, when you install it from us, as a ZIP file or with Composer, asks `updates.unleash-wp.com` for new versions and sends its own version number.

[Privacy policy of UnleashWP](https://www.unleash-wp.com/en/privacy-policy/)
