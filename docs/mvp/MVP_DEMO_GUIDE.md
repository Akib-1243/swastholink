# MVP acceptance walkthrough (no dedicated demo functionality)

This historical filename is retained for existing documentation links. The dedicated demo overlay, demo discovery endpoint and normal-deployment synthetic accounts are excluded from the approved MVP. Use the current source and acceptance criteria as authority.

Use existing approved frontend routes and real application workflows in a disposable test environment only. Synthetic fixtures are test data, never public demo functionality. Record exact test commands, expected and observed results, authorization/consent failures, and evidence. Verify identity, public catalogue, connections, consent, clinical records, health views, exchange, AI, revocation, audit and release gates against MVP_ACCEPTANCE_CRITERIA.md. Do not treat unimplemented pages or APIs as passing. Do not expose real patient data or credentials.

Local fallback: native servers with isolated test fixtures. Hosted use requires validated upstreams, application authorization and direct-origin integration tests. The AI evaluation fixture is restricted to local/testing; live provider processing is not implemented.
