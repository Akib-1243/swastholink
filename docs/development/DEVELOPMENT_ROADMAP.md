# Full product delivery roadmap

Every stage delivers production-intended capabilities, not a separate minimal product. No dates or completion are assumed.

| Stage | Scope                                                                       | Exit evidence                                                                                 |
| ----- | --------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| 1     | Repository, CI, environment, identity, organization, tenancy and governance | Builds, migrations, session, RBAC/ABAC/ReBAC, audit and isolation                             |
| 2     | Health, Professional, Structure, Access and Network                         | Verified identity, public directories, consent, longitudinal records and cross-app navigation |
| 3     | Provider and Care                                                           | Clinical, booking, diagnostic, medication, referral and operational lifecycle tests           |
| 4     | Connect and Intelligence                                                    | Authorized exchange, provenance, partner profile and model evaluation gates                   |
| 5     | Finance and Supply                                                          | Ledger reconciliation, payment callbacks, procurement, inventory and role segregation         |
| 6     | Response and ecosystem operations                                           | Verified dispatch partners, human escalation, failure and clinical safety drills              |
| 7     | Complete release                                                            | All registry items traceable; security, privacy, operational and domain sign-offs             |

For the steps and order of each feature, follow the [feature workflow](FEATURE_WORKFLOW.md).

Implement contract → migration → policy → service → test → SDK → UI → E2E → evidence. Activation is gated even when the complete product scope is retained.
