// PreToolUse hook: stops Claude Code from writing to Git or GitHub, or deploying.
// It catches mistakes; it is not a sandbox. See docs/ai/GIT_SAFETY.md.
import { readFileSync } from "node:fs"
import { pathToFileURL } from "node:url"

const GIT_WRITES = new Set(
  (
    "add am apply bisect checkout cherry-pick clean clone commit commit-tree fast-import " +
    "fetch filter-branch filter-repo gc init merge mv notes prune pull push rebase replace " +
    "reset restore revert rm send-pack sparse-checkout submodule subtree switch " +
    "symbolic-ref update-index update-ref write-tree"
  ).split(" ")
)

// These read or write depending on their arguments, so only known read forms pass.
const READ_FORMS = {
  branch: /^(\s+(--show-current|--list|-[arv]+|--all|--remotes))*$/,
  config:
    /^\s+(--(global|local|system)\s+)?(--get(-all)?|--list|-l|get|list)\b/,
  reflog: /^(\s+show\b.*)?$/,
  remote: /^(\s+(-v|show\b.*|get-url\b.*))?$/,
  stash: /^\s+(list|show)\b/,
  tag: /^(\s+(-l|--list)\b.*)?$/,
  worktree: /^\s+list\b/,
}

const GIT =
  /\bgit(?:\.exe)?["']?((?:\s+(?:(?:-C|-c|--git-dir|--work-tree)\s+(?:"[^"]*"|'[^']*'|\S+)|-[\w-]+(?:=\S+)?))*)\s+["']?([a-z][a-z-]*)([^;&|\r\n"')`]*)/gi
const GH =
  /\bgh(?:\.exe)?["']?(?:\s+(?:-R|--repo)(?:\s+|=)\S+)*\s+([a-z-]+)(?:\s+(?:-R|--repo)(?:\s+|=)\S+)*(?:\s+([a-z-]+))?/gi
const GH_READS = /^(view|list|status|diff|checks)$/
const GH_GROUPS =
  /^(api|auth|cache|codespace|gist|issue|label|pr|project|release|repo|ruleset|run|secret|variable|workflow)$/
const DEPLOY =
  /(?:^|[;&|\r\n(]\s*|\b(?:npx|pnpm dlx|pnpm exec)\s+)(vercel|wrangler|neonctl|neon|render)(?:\.exe)?(?=\s|$)/im

export function blockedReason(command) {
  for (const [, , name, rest] of command.matchAll(GIT)) {
    const sub = name.toLowerCase()
    const readForm = READ_FORMS[sub]
    if (GIT_WRITES.has(sub) || (readForm && !readForm.test(rest.trimEnd())))
      return `git ${sub}`
  }
  for (const [, group, verb = ""] of command.matchAll(GH))
    if (GH_GROUPS.test(group) && !GH_READS.test(verb))
      return `gh ${group} ${verb}`.trim()
  const deploy = command.match(DEPLOY)
  return deploy ? deploy[1] : null
}

if (import.meta.url === pathToFileURL(process.argv[1] ?? "").href) {
  try {
    const { tool_input } = JSON.parse(readFileSync(0, "utf8"))
    const { command, input } = tool_input ?? {}
    const reason = blockedReason(String(command ?? input ?? ""))
    if (reason) {
      console.error(
        `Blocked "${reason}": only the human owner writes to Git or GitHub, or deploys (AGENTS.md). Give the owner the command to run instead.`
      )
      process.exitCode = 2
    }
  } catch (error) {
    console.error(`Git guard could not read the command: ${error.message}`)
    process.exitCode = 2
  }
}
