# Identity enforcement

**Status:** Proposed full-product requirement; approval and executable evidence pending.

Keep the approved centralized session direction; do not silently replace with OIDC or JWT. Review exact handoff, cookie flags, CSRF, MFA and challenge contracts against code. Authorization order: authenticated principal, account standing, verified membership/workspace, capability, object scope, relationship and applicable consent, purpose and field projection. Recheck at mutation and disclosure. Deny by default; UI visibility not authority. Privileged access requires MFA and step-up based on approved policy. Break-glass requires approved emergency purpose, minimal scope, expiry, independent review and immutable audit; no broad bypass.
