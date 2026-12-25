# Install

The short way for Claude Code is in the [README](../README.md). This page has the other assistants and the details.

## What you need

- A test copy of your site with a current version of WordPress and PHP
- The plugin [Easy Fields](https://www.unleash-wp.com/en/plugins/easy-fields/) on that site, installed and activated
- One of the assistants on this page
- For blocks: [WP-CLI](https://wp-cli.org), so the assistant can check its work
- For a website without code: also the plugin [MCP Adapter](https://wordpress.org/plugins/mcp-adapter/), an assistant that runs on your computer and, for some of the ways to connect, Node.js. A site on your own computer works without the connection when your assistant has a terminal and WP-CLI. To connect the assistant to the site, follow the [quick start](https://support.unleash-wp.com/en/guides/easy-fields/ai-quick-start)

## Your assistant

**Claude Code**

```text
/plugin install easy-fields --marketplace unleash-wp/easy-fields-skills
```

If your Claude Code does not know this command, update it with `claude update`.

**Codex**

```bash
codex plugin marketplace add unleash-wp/easy-fields-skills
```

```bash
codex plugin add easy-fields@unleashwp
```

**ChatGPT:** in the desktop app, run the first Codex command above, restart the app and install Easy Fields from its plugin list. On the web and on the phone it does not work yet, because Easy Fields is not in the plugin directory of ChatGPT.

**GitHub Copilot CLI**

```bash
copilot plugin marketplace add unleash-wp/easy-fields-skills
```

```bash
copilot plugin install easy-fields@unleashwp
```

**VS Code with Copilot:** open the Command Palette, choose **Chat: Install Plugin from Source** and enter `https://github.com/unleash-wp/easy-fields-skills`.

**Cursor:** copy this repository to `~/.cursor/plugins/local/easy-fields`, then run **Developer: Reload Window**.

**Other assistants** that read skills: copy the folders in `skills/` to the skills folder of your project, for example `.agents/skills/`.

To see that it worked, ask your assistant: "Which skills do you have for Easy Fields?" It should name two.

We tested Claude Code and Codex. The steps for Copilot, VS Code and Cursor follow their documentation.

## A starter theme

You do not need one. For a whole website from nothing, [Shaderbit](https://github.com/unleash-wp/shaderbit-dev) or [Kerbit](https://github.com/unleash-wp/kerbit-dev) saves work, and their README shows how to install them. Your own website and free community projects are free; websites for clients, paid products and SaaS need an Enterprise License, business@unleash-wp.com.

## Easy Fields with Composer

Use this when you manage your site with Composer. Run this in the folder of your `composer.json`:

```bash
composer config repositories.unleashwp '{"type": "composer", "url": "https://composer.unleash-wp.com/free", "only": ["unleashwp/*"]}'
composer config allow-plugins.composer/installers true
composer require composer/installers unleashwp/easy-fields
```

`only` lets this repository provide packages of UnleashWP and nothing else. `composer/installers` puts the plugin into `wp-content/plugins/easy-fields`. If your plugins are somewhere else, name the folder in `composer.json`:

```json
"extra": {
	"installer-paths": {
		"web/app/plugins/{$name}/": [ "type:wordpress-plugin" ]
	}
}
```

Then activate it under **Plugins**, or with `wp plugin activate easy-fields`.

## When something does not work

- The block is not in the editor: ask your assistant to check it with Easy Fields and to show you the result. For blocks in a `blocks/` folder you can also run `wp easy-fields check` in the folder of your site. It names the file and the mistake. For blocks registered in PHP it names only some mistakes in the definition and none in the output.
- The assistant does not connect to the site: see the table at the end of [connect.md](../skills/easy-fields-website/references/connect.md) and the [quick start](https://support.unleash-wp.com/en/guides/easy-fields/ai-quick-start).
