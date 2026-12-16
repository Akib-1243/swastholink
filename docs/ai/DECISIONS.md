# AI workflow decisions

Product and architecture decisions belong in the [architecture decisions](../architecture/ARCHITECTURE_DECISIONS.md) and the [decision register](../governance/DECISION_REGISTER.csv). This page records only how the agents are set up.

| ID    | Decision                                                                                                              | Status                             |
| ----- | --------------------------------------------------------------------------------------------------------------------- | ---------------------------------- |
| AI-01 | The human owner alone performs Git writes, pull requests, merges and deployments                                      | Requested by the owner, 2026-12-16 |
| AI-02 | Agent roles are as listed in the [AI workflow](DEVELOPMENT_WORKFLOW.md)                                               | Requested by the owner, 2026-12-16 |
| AI-03 | `AGENTS.md` is the only rule source; `docs/ai` links to existing documents instead of copying them                    | Proposed, owner to confirm         |
| AI-04 | No active MCP configuration is committed; `tests/integration/native-routing.test.mjs` also forbids a root `.mcp.json` | Proposed, owner to confirm         |
| AI-05 | No orchestration framework; the owner passes handoffs between agents                                                  | Proposed, owner to confirm         |
