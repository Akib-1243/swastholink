# Production operations and real integrations

**Proposed operating requirements; provider contracts, legal basis and numeric targets remain unapproved.**

| Area                       | Required before live activation                                                                                                         |
| -------------------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| Identity                   | Real email provider, verified sender, recovery, session revocation, MFA policy and abuse controls                                       |
| Clinical                   | Credentialed clinicians, signed record lifecycle, amendment, consent, retention and safe downtime procedure                             |
| Diagnostics and medication | Validated partner identity, units/codes, result provenance, prescription authority and review                                           |
| Payments and claims        | Approved payment/coverage partners, signed callbacks, idempotent ledger posting, settlement/refund reconciliation; no raw card storage  |
| Supply                     | Supplier verification, lot/expiry traceability, stock reconciliation, approved procurement authority                                    |
| Response                   | Verified dispatch/response service, human escalation, coverage and availability disclosure, fallback and incident review                |
| Exchange                   | Partner agreement, authenticated connection, profile validation, patient mapping, replay handling, provenance                           |
| AI                         | Approved provider/data-processing terms, task authorization, evaluation, human review, monitoring and explicit failure                  |
| Operations                 | Staff access reviews, uptime/latency/error monitoring, redacted logs, backup restore, migration rollback, incident response and support |

## Environment separation

Local and staging use synthetic data and isolated credentials. Production uses separate secrets, protected data, restricted service accounts, change approvals and access logging. Verify live service connectivity with approved test methods; no test payment, fake provider or simulated response is shown as real.

## Release control

Document service owners, on-call contacts, severity thresholds, escalation, RPO/RTO, retention, uptime targets, capacity, cost controls and operating procedures. Values require actual business approval and load/restore tests. Release only authorized features; fail closed on missing dependencies. Record rollback and forward migration recovery.

## Compliance and clinical safety

Obtain Bangladesh-specific legal, privacy, professional practice and healthcare regulatory review as appropriate to each product. No legal compliance, accreditation, clinical validation or partner connection is asserted by this specification.
