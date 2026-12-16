import assert from "node:assert/strict"
import { spawnSync } from "node:child_process"
import { readFileSync } from "node:fs"
import { fileURLToPath } from "node:url"
import test from "node:test"

import { blockedReason } from "../../.claude/hooks/block-git-writes.mjs"

const hook = fileURLToPath(
  new URL("../../.claude/hooks/block-git-writes.mjs", import.meta.url)
)

test("agent guard blocks Git, GitHub and deployment writes", () => {
  for (const command of [
    "git add .",
    "git commit -m 'x'",
    "git push",
    "git -C . push origin main",
    "git -c push.default=current push",
    'git -C "E:/some folder" commit -m x',
    "git --no-pager push",
    "pnpm lint && git push origin main",
    "bash -c 'git push'",
    "FOO=1 git.exe pull",
    "& 'C:/Program Files/Git/cmd/git.exe' push",
    "git branch feature/x",
    "git branch -D old",
    "git branch --show-current && git switch main",
    "git stash",
    "git tag v1",
    "git remote add x y",
    "git config user.name x",
    "git worktree add ../x",
    "gh pr create",
    "gh pr merge 1",
    "gh -R owner/repo pr create",
    "gh pr --repo owner/repo merge 1",
    "gh api repos/x/y/pulls",
    "gh workflow run ci.yml",
    "npx vercel deploy",
    "vercel --prod",
    "cd apps/web && vercel",
  ])
    assert.ok(blockedReason(command), command)
})

test("agent guard allows reads, checks and unrelated words", () => {
  for (const command of [
    "git status --short",
    "git diff --stat",
    "git --no-pager log -5",
    "git show HEAD",
    "git branch --show-current",
    "git branch -a",
    "git branch | head",
    "git remote -v",
    "git config --get core.hooksPath",
    "git stash list",
    "git merge-base main HEAD",
    "git ls-files | grep add",
    "gh pr view 1",
    "gh -R owner/repo pr view 1",
    "cat .github/workflows/ci.yml",
    "cat .gitignore",
    "pnpm build",
    "pnpm test:native",
    "cat render.yaml",
  ])
    assert.equal(blockedReason(command), null, command)
})

test("agent guard exits with the blocking code, also on bad input", () => {
  const run = (input) =>
    spawnSync(process.execPath, [hook], { input, encoding: "utf8" }).status
  const call = (command) => JSON.stringify({ tool_input: { command } })
  assert.equal(run(call("git push")), 2)
  assert.equal(run(call("git status")), 0)
  assert.equal(run("not json"), 2)
  assert.equal(run(JSON.stringify({ tool_input: { input: "git push" } })), 2)
})

test("agent guard runs for every tool that can send a command", () => {
  const { hooks } = JSON.parse(
    readFileSync(new URL("../../.claude/settings.json", import.meta.url))
  )
  const matcher = new RegExp(`^(?:${hooks.PreToolUse[0].matcher})$`)
  for (const tool of [
    "Bash",
    "PowerShell",
    "Monitor",
    "mcp__terminal__run_in_terminal",
    "mcp__plugin_desktop-commander_desktop-commander__start_process",
    "mcp__plugin_desktop-commander_desktop-commander__interact_with_process",
  ])
    assert.match(tool, matcher)
})
