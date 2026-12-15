# Trust-boundary threats

**Status:** Proposed full-product requirement; approval and executable evidence pending.

Browser to public origin: CSRF, XSS, session theft; test token validation, CSP, encoding and rotation. Rewrites to upstream: direct-origin bypass and forged forwarding headers; verify independent policy and trusted proxy configuration. API to DB: injection and cross-tenant leaks; parameterize, scope, restrict roles. API to R2: exposed object URLs; private bucket, short-lived authorization, revocation design. API to AI: prompt injection, unauthorized sources, excessive retention; treat documents as untrusted, limit tools, validate results. Partner callbacks: spoofing and replay; signed ingress and deduplication. Map each threat to owner, mitigation, residual risk and negative test.
