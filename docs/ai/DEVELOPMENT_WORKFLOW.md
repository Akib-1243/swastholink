# AI development workflow

How the owner and the agents share one task. The engineering steps inside a task are in the [feature workflow](../development/FEATURE_WORKFLOW.md).

## Roles

| Who                | Does                                                                                        | Does not                                         |
| ------------------ | ------------------------------------------------------------------------------------------- | ------------------------------------------------ |
| Human owner        | Approves architecture, tasks and results; does every Git write, pull request, merge, deploy | Hand approval to an agent                        |
| ChatGPT            | Architecture advice, specifications, task breakdown, final architecture audit               | Edit the repository                              |
| Claude Code        | Main implementation, documentation, assigned fixes                                          | Approve its own work                             |
| Codex              | Independent read-only code and security review, debugging, test verification                | Edit files; it reports findings                  |
| Google Antigravity | Browser tests, responsive checks, visual QA, user journeys                                  | Fix code; use any account or data that is real   |
| GitHub Copilot     | Autocomplete and small edits inside the file the owner has open                             | Multi-file features, pull requests, coding agent |

## One task from start to finish

1. **Plan.** ChatGPT drafts the specification. The owner approves it and fills in a [handoff](TASK_HANDOFF_TEMPLATE.md), or an "Agent task" issue.
2. **Branch.** The owner creates the branch.
3. **Build.** Claude Code implements the slice, runs the checks and completes the handoff. It leaves the changes uncommitted.
4. **Review.** Codex reviews the working-tree diff against the handoff and reports findings by severity, with file and line.
5. **Visual QA.** For UI changes, Antigravity checks the local app with synthetic data and reports steps, screen size and result.
6. **Fix.** The owner chooses which findings matter. Claude Code fixes them, and steps 4 and 5 repeat for what changed.
7. **Audit.** For architecture, security or consent changes, ChatGPT checks the result against the specification.
8. **Ship.** The owner reads the diff, commits, pushes, opens the pull request, waits for CI and merges.

Small changes may skip steps 1, 5 and 7. Steps 4 and 8 are never skipped.

## Working rules

- One agent writes at a time. If files change unexpectedly, stop and ask.
- Agents do not talk to each other. MCP connects an agent to tools, not to another agent. The owner carries the handoff between them.
- The reviewer works from the handoff and the diff, not from the author's reasoning.
- A handoff reports checks that actually ran. "Not run" is a valid answer; a guess is not.
