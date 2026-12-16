# Git safety

The rule is in [AGENTS.md](../../AGENTS.md): only the human owner writes to Git or GitHub, or deploys. This page says how far each tool enforces it.

## What is enforced

| Agent          | Protection in this repository                                                          | Known limit                                                                                                              |
| -------------- | -------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------ |
| Claude Code    | Deny rules in `.claude/settings.json` and a hook, `.claude/hooks/block-git-writes.mjs` | Reads command text only. A script file that calls Git, or an unusual spelling, can pass                                  |
| Codex          | Read-only sandbox in `.codex/config.toml`; command rules in `.codex/rules/git.rules`   | Loads only when the project is trusted. Rules do not see inside `powershell.exe -Command`, so read every approval prompt |
| Antigravity    | Instructions only, from `AGENTS.md`                                                    | Permissions are personal settings; add the deny list below                                                               |
| GitHub Copilot | Instructions only, from `.github/copilot-instructions.md` and `AGENTS.md`              | Terminal approval is a personal setting, and `false` asks rather than blocks                                             |
| ChatGPT        | None needed while it has no write access                                               | Depends on the permission chosen when GitHub is connected                                                                |

These stop mistakes. They are not a security boundary: every local agent runs as your Windows user and can reach the same Git credentials. GitHub cannot tell your push from an agent's push made with your key.

The hook checks Bash, PowerShell, Monitor, the app's Terminal panel and Desktop Commander. A new tool that can run commands must be added to its matcher in `.claude/settings.json` and to the guard test.

The Claude hook also blocks a shell command that only mentions a Git write, such as searching for that text. Claude should use its file and search tools for that, not a reworded command.

## Steps only the owner can do

### 1. Protect your credentials

This is the strongest local protection. Use an SSH key with a passphrase, and do not leave it unlocked in `ssh-agent` while agents work. Give agents only a separate, read-only GitHub token, never your own.

### 2. Antigravity deny list

Add these to the Deny list in Antigravity's permission settings. Deny wins over Ask and Allow.

```text
command(git add)
command(git commit)
command(git push)
command(git pull)
command(git merge)
command(git rebase)
command(git reset)
command(git checkout)
command(git switch)
command(git branch)
command(git stash)
command(gh)
command(vercel)
```

On Windows, Antigravity matches PowerShell and cmd commands exactly, so these may miss commands with arguments. Keep the "Request Review" preset, and never use "Turbo" in this repository.

### 3. Copilot terminal approval

In VS Code **User** settings (workspace settings do not apply to current Copilot sessions):

```json
{
  "chat.tools.terminal.autoApprove": {
    "git": false,
    "gh": false,
    "vercel": false
  }
}
```

### 4. Protect `main` and `develop` on GitHub

Open **Settings > Rules > Rulesets > New branch ruleset**, target `main` and `develop`, set it to Active and turn on:

- Restrict deletions
- Block force pushes
- Require a pull request before merging, with all comments resolved
- Require status checks to pass: `Frontend`, `Laravel` and `FastAPI`

Set required approvals to 1, because the [feature workflow](../development/FEATURE_WORKFLOW.md#10-update-the-docs-and-merge) asks for a second person. GitHub does not let authors approve their own pull requests, so this needs a teammate with write access. Leave the bypass list empty.

Availability can depend on your GitHub plan and on whether the repository is private. If GitHub says a ruleset is not enforced, the rule is only a convention.

Also check these settings:

- **Actions > General > Workflow permissions**: read-only, and "Allow GitHub Actions to create and approve pull requests" off.
- **General > Pull Requests**: "Allow auto-merge" off.
- **Collaborators** and installed GitHub Apps: remove write access that is not needed. Do not enable the Copilot coding agent.

### 5. Keep deployment manual

`render.yaml` already sets `autoDeploy: false`. Nothing in this repository limits Vercel: a connected project normally deploys on every push. In each of the five Vercel projects, check the Git settings and turn off automatic production deployment until the release checks in the [deployment guide](../development/DEPLOYMENT_GUIDE.md) pass.

## Testing the protection

```bash
node --test tests/integration/agent-guard.test.mjs
codex execpolicy check --rules .codex/rules/git.rules -- git push
```

The first also runs in CI as part of `pnpm test`. The second should answer `forbidden`.
