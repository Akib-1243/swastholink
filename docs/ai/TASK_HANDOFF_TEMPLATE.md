# Task handoff template

Copy this into the issue or the next agent's prompt. Do not commit filled copies. Never include secrets or patient data.

```markdown
## Task

- Goal:
- Feature and slice:
- From -> to:
- Branch (created by the owner):
- Approved by the owner: yes / no

## Scope

- May change:
- Must not change:
- Documents to read:
- Done when:

## Result

- Files changed:
- What was done:
- Decisions or assumptions:

## Checks

| Command | Result (pass / fail / not run) | Notes |
| ------- | ------------------------------ | ----- |

## Open points

- Failures, risks and blockers:
- Questions for the owner:
- How to undo:
- Suggested commit message (the owner commits):
```

A reviewer replaces **Result** with findings: severity, `file:line`, what goes wrong, and a suggested fix.
