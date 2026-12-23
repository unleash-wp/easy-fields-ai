# Connect the assistant to a WordPress site

Help the user step by step, one step per message. The same with other setups, for the user to read: https://support.unleash-wp.com/en/guides/easy-fields/ai-quick-start

## What they need

- WordPress 7.2 or newer and PHP 8.1 or newer
- The plugins **Easy Fields** and **MCP Adapter** (by WordPress.org), both active
- A desktop app or coding assistant that can start MCP servers, such as Claude Desktop, Claude Code or Cursor, and Node.js 18 or newer. The web versions of Claude and ChatGPT cannot sign in to the site with an Application Password
- Best: a test copy of the site

## Steps

1. Install and activate both plugins under **Plugins → Add Plugin**. Easy Fields comes from UnleashWP as a ZIP file: choose **Upload Plugin**. The user downloads it from the website of Easy Fields: https://www.unleash-wp.com/en/plugins/easy-fields/. Never take it from another website.
2. Under **Users → Add User** make a user for the assistant with the role **Editor**. That is enough for pages and pictures. The menu needs an Administrator, so the user can set it themselves.
3. Log in as that user, open **Profile**, and create an **Application Password**. It needs HTTPS or a local site.
4. Put this into the MCP settings of the app. The user fills in address, name and password there, never in the chat:

```json
{
  "mcpServers": {
    "my-wordpress-site": {
      "command": "npx",
      "args": ["-y", "@automattic/mcp-wordpress-remote@0.5.6"],
      "env": {
        "WP_API_URL": "https://example.com/wp-json/mcp/mcp-adapter-default-server",
        "WP_API_USERNAME": "your-username",
        "WP_API_PASSWORD": "your-application-password"
      }
    }
  }
}
```

Use the settings of the user account, not a file in the project such as `.mcp.json` or `.cursor/mcp.json`: a project file can end up in a repository. Do not open, print or edit the file once the password is in it. The address must start with `https://`, except for a site on the user's own computer. If the password was shown in the chat or committed, tell the user to revoke it under **Users → Profile** and create a new one.

5. Restart the app and list the abilities of the site. Names that start with `easy-fields/` mean it works.

MCP Adapter shows three tools: one lists abilities, one describes one, one runs one. Run `easy-fields/describe-site` through the last one.

## When it does not work

| What happens | Check |
|---|---|
| No abilities | Are both plugins active? Was the app restarted? |
| No `easy-fields/` names | Is Easy Fields active, and WordPress 7.2 or newer? |
| Sign-in fails | Is the Application Password of the same user, and does the site use HTTPS? |
| "You may not" | The user of the assistant lacks a right. Let the site owner do this step |
