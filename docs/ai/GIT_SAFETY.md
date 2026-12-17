# Git safety

The rule is in [AGENTS.md](../../AGENTS.md): agents may write to Git, GitHub or deploy when the human explicitly asks.

## What is enforced

| Agent          | Protection in this repository                                                          | Known limit                                                                                                              |
| -------------- | -------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------ |
| Claude Code    | Repository settings and a hook block Git writes in command tools                 | Human-authenticated credentials and hosted-provider protections remain the final boundary                               |
| Codex          | Workspace-write sandbox and explicit human-authorized rules                               | Automatic approval review may require the owner to run a Git write                                                         |
| Antigravity    | Instructions only, from `AGENTS.md`                                                      | Permissions are personal settings                                                                                          |
| GitHub Copilot | Terminal auto-approval plus `.github/copilot-instructions.md` and `AGENTS.md`            | Terminal approval is a personal setting                                                                                    |
| ChatGPT        | None needed while it has no write access                                               | Depends on the permission chosen when GitHub is connected                                                                |

These controls rely on the human's explicit request and credential/hosted-provider protections. Every local agent runs as your Windows user and can reach the same credentials.

The hook checks Bash, PowerShell, Monitor, the app's Terminal panel and Desktop Commander. A new tool that can run commands must be added to its matcher in `.claude/settings.json` and to the guard test.

The Claude hook also blocks a shell command that only mentions a Git write, such as searching for that text. Claude should use its file and search tools for that, not a reworded command.

## Copilot terminal approval

This workspace setting auto-approves terminal commands in the Copilot session:

```json
{
  "chat.tools.terminal.autoApprove": {
    "git": true,
    "gh": true,
    "vercel": true
  }
}
```

## Protect `main` and `develop` on GitHub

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

## Keep deployment manual

`render.yaml` already sets `autoDeploy: false`. Nothing in this repository limits Vercel: a connected project normally deploys on every push. In each of the five Vercel projects, check the Git settings and turn off automatic production deployment until the release checks in the [deployment guide](../development/DEPLOYMENT_GUIDE.md) pass.

## Testing the policy

```bash
node --test tests/integration/agent-guard.test.mjs
```
