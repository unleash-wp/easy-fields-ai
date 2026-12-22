# Easy Fields for AI assistants

Tell your AI assistant what you need, and it builds WordPress blocks or a whole website with [Easy Fields](https://support.unleash-wp.com/en/guides/easy-fields/introduction).

Easy Fields is our WordPress plugin for blocks with form fields: an editor fills in an image, a title and a link, and your PHP file prints them. Everyone can change the content later in the WordPress editor, without AI.

This repository holds the knowledge for your assistant, as text files called skills. It is not the WordPress plugin.

## What you need

- A test copy of your site with WordPress 7.2 or newer and PHP 8.1 or newer
- The plugin Easy Fields on that site, installed and activated, see below
- One of the assistants below
- For blocks: [WP-CLI](https://wp-cli.org), so the assistant can check its work
- For a website without code: also the plugin [MCP Adapter](https://wordpress.org/plugins/mcp-adapter/), Node.js 18 or newer and an assistant that runs on your computer. The skill helps you connect them, or follow the [quick start](https://support.unleash-wp.com/en/guides/easy-fields/ai-quick-start)

### Get Easy Fields

Choose one way.

**ZIP file:** [download it](https://downloads.unleash-wp.com/easy-fields), go to **Plugins → Add Plugin → Upload Plugin**, choose the file, click **Install Now** and then **Activate**. More in the [handbook](https://support.unleash-wp.com/en/guides/easy-fields/installation).

**Composer**, when you manage your site with it. Run this in the folder of your `composer.json`:

```bash
composer config repositories.unleashwp composer https://composer.unleash-wp.com/free
composer config allow-plugins.composer/installers true
composer require composer/installers unleashwp/easy-fields
```

`composer/installers` puts the plugin into `wp-content/plugins/easy-fields`. If your plugins are somewhere else, name the folder in `composer.json`:

```json
"extra": {
	"installer-paths": {
		"web/app/plugins/{$name}/": [ "type:wordpress-plugin" ]
	}
}
```

Then activate it under **Plugins**, or with `wp plugin activate easy-fields`.

## 1. Install

**Claude Code**

```text
/plugin install easy-fields --marketplace unleash-wp/easy-fields-ai
```

This needs Claude Code 2.1.275 or newer. Update an older one with `claude update`.

**Codex**

```bash
codex plugin marketplace add unleash-wp/easy-fields-ai
```

```bash
codex plugin add easy-fields@unleashwp
```

**ChatGPT:** in the desktop app, run the first Codex command above, restart the app and install Easy Fields from its plugin list. On the web and on the phone it does not work yet, because Easy Fields is not in the plugin directory of ChatGPT.

**GitHub Copilot CLI**

```bash
copilot plugin marketplace add unleash-wp/easy-fields-ai
```

```bash
copilot plugin install easy-fields@unleashwp
```

**VS Code with Copilot:** open the Command Palette, choose **Chat: Install Plugin from Source** and enter `https://github.com/unleash-wp/easy-fields-ai`.

**Cursor:** copy this repository to `~/.cursor/plugins/local/easy-fields`, then run **Developer: Reload Window**.

**Other assistants** that read skills: copy the folders in `skills/` to the skills folder of your project, for example `.agents/skills/`.

To see that it worked, ask your assistant: "Which skills do you have for Easy Fields?" It should name two.

We tested Claude Code and Codex. The steps for Copilot, VS Code and Cursor follow their documentation.

## 2. Give it a first task

### You write code

Open your theme folder in your assistant and write:

```text
Make a block "Service" with Easy Fields: image, title, text and a link.
```

What happens: the assistant writes `blocks/service/block.php` with the fields and `blocks/service/render.php` with the HTML. It checks both with `wp easy-fields check`, or gives you the command if it cannot run it. The block is then in the editor. There is no build step.

This is what `block.php` looks like:

```php
<?php
return array(
	'name'        => 'acme/service',
	'title'       => 'Service',
	'easy_fields' => array(
		'image' => array( 'type' => 'image', 'label' => 'Image' ),
		'title' => array( 'type' => 'string', 'label' => 'Title' ),
		'text'  => array( 'type' => 'textarea', 'label' => 'Text' ),
		'link'  => array( 'type' => 'link', 'label' => 'Link', 'with_title' => true ),
	),
);
```

Without Easy Fields the values stay in your WordPress content, but a block like this prints nothing until the plugin is active again.

More to try:

```text
Add an options page "Company" with phone, email and opening hours, and show them in the footer.
```

### You want a website and do not write code

```text
Build a website for my flower shop with Easy Fields. I have never used WordPress.
```

What happens:

1. The assistant helps you connect it to your site, one step at a time. You do this once.
2. It asks for the facts in one message: pages, address, phone, opening hours, pictures.
3. It shows you a plan. You say yes or change it.
4. It builds the pages as drafts. You look at them and publish.

More to try:

```text
Add a page "Weddings" to my website as a draft: a short text, three pictures and a button to call us.
```

## The two skills

Your assistant picks the right one by itself.

| Skill | For |
|---|---|
| `easy-fields-blocks` | Blocks, post fields and options pages in PHP |
| `easy-fields-website` | Pages and whole websites, without code |

## What the skills do and send

- The skills are text files. They collect no data and contain no passwords. Your assistant follows them and does the work with its own tools.
- `easy-fields-website` works through a connection that you set up in your assistant. With the setup in the skill, your assistant starts the npm package `@automattic/mcp-wordpress-remote`, which talks to your own site. You enter the address, user name and Application Password in the settings of your assistant, never in the chat.
- With your permission, your assistant creates drafts on your site, uploads pictures and changes texts and menus. A change to a published page is live at once, so the skill tells the assistant to show you the text and ask first.
- `easy-fields-blocks` writes block, field and template files (PHP, CSS, HTML and `theme.json`) into your theme folder. It lets your assistant run the commands `wp easy-fields check` and `wp easy-fields render` on your copy of the site.
- What your assistant reads on your site goes to the provider of your assistant.
- The skills send nothing to UnleashWP. The plugin Easy Fields itself, when you install it from us, as a ZIP file or with Composer, asks `updates.unleash-wp.com` for new versions and sends its own version number.

## Help

- The block is not in the editor: run `wp easy-fields check` in the folder of your site. It names the file and the mistake. Check too that the folder `blocks` is in the active theme
- The assistant does not connect to the site: see the table at the end of [connect.md](skills/easy-fields-website/references/connect.md) and the [quick start](https://support.unleash-wp.com/en/guides/easy-fields/ai-quick-start)
- Questions, mistakes and security reports: [contact UnleashWP](https://www.unleash-wp.com/en/contact/?topic=support)
- [Privacy policy of UnleashWP](https://www.unleash-wp.com/en/privacy-policy/)

## License

GPL-2.0-or-later, see [LICENSE](LICENSE).
