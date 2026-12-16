# MCP setup

Nothing here is connected. These are examples for the owner to apply to personal settings. No active MCP configuration is committed, and a repository test forbids a root `.mcp.json`.

MCP gives an agent tools, such as reading GitHub issues. It does not let agents talk to each other. Every agent works without it, so add a server only when a task needs it.

## Read-only GitHub access

1. On GitHub, create a **fine-grained** personal access token for this repository only. Give it an expiry date and read-only access to Contents, Issues, Pull requests and Actions.
2. Store it in a user environment variable called `GITHUB_PAT_READONLY`. Never put the value in a file in this repository, a prompt or a screenshot.
3. Use the read-only address, `https://api.githubcopilot.com/mcp/readonly`. The token limits matter more than the address, because they hold even if a client is misconfigured.

| Client         | Where the configuration goes               | Transports                  | GitHub sign-in, done by the owner        |
| -------------- | ------------------------------------------ | --------------------------- | ---------------------------------------- |
| Claude Code    | Local scope, through `claude mcp add`      | Local command, HTTP         | Token                                    |
| Codex          | `~/.codex/config.toml`                     | Local command, HTTP         | Token from an environment variable       |
| Antigravity    | `~/.gemini/config/mcp_config.json`         | Local command, HTTP; no SSE | Token                                    |
| GitHub Copilot | `~/.copilot/mcp-config.json`               | Local command, HTTP, SSE    | GitHub sign-in in VS Code 1.101 or later |
| ChatGPT        | No file; **Settings > Plugins** on the web | Remote only: HTTP, SSE      | GitHub sign-in                           |

The formats were checked against each vendor's documentation on 2026-12-16. No connection has been tested.

### Claude Code

Run in a terminal that has the `claude` command. Keep the single quotes so the variable name is stored, not the token. Then check it with `claude mcp get github`; if the variable is not expanded there, remove the entry rather than pasting the token.

```powershell
claude mcp add --transport http github https://api.githubcopilot.com/mcp/readonly -H 'Authorization: Bearer ${GITHUB_PAT_READONLY}'
```

### Codex

```toml
[mcp_servers.github]
url = "https://api.githubcopilot.com/mcp/readonly"
bearer_token_env_var = "GITHUB_PAT_READONLY"
```

### Antigravity

Merge this into the existing `mcpServers` object. The documented form stores the token itself in this personal file, so do not copy or share the file.

```json
{
  "mcpServers": {
    "github": {
      "serverUrl": "https://api.githubcopilot.com/mcp/readonly",
      "headers": { "Authorization": "Bearer YOUR_READ_ONLY_TOKEN" }
    }
  }
}
```

### GitHub Copilot

```json
{
  "mcpServers": {
    "github": {
      "type": "http",
      "url": "https://api.githubcopilot.com/mcp/readonly"
    }
  }
}
```

VS Code's older `.vscode/mcp.json` format uses `servers` instead of `mcpServers` and is being retired in February 2027.

### ChatGPT

ChatGPT has no local MCP file. Connect GitHub under **Settings > Plugins**, select only this repository if GitHub offers the choice, and choose "Always ask" or "Allow read actions". Never choose "Allow all actions".

## Browser testing

Antigravity has its own browser. In **Settings > Browser > Browser Actuation Rules**, allow only `localhost:3000` to `localhost:3004`, and use synthetic accounts.

If another agent needs a browser, the Playwright MCP server runs with `npx @playwright/mcp@latest --isolated`, which keeps no saved profile. Its `--allowed-origins` option is not a security boundary. The committed browser tests (`pnpm test:browser`) need no MCP.

## Do not connect

- Any server with write access to GitHub.
- The production Neon, Render, Vercel or Cloudflare accounts.
- Any source of real patient data.
