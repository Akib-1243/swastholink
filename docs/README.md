# SwasthoLink — Full Product Master Documentation v1.0

**Full healthcare product target; no reduced MVP scope.** This v1.0 specification defines the intended product scope; it is not a completed implementation, approved clinical protocol, or production certification.

`/api/v1` is the HTTP API route namespace, not a separate product version. The v1.0 label identifies the full-product specification baseline, not a release claim.

The figures below describe registered inventory only. They are not counts of verified, working business operations or production-ready features.

| Scope                        | Count |
| ---------------------------- | ----: |
| Product areas                |    12 |
| Applications                 |     5 |
| Services                     |     2 |
| Workspace packages           |     7 |
| Frontend pages               |   465 |
| Laravel domains              |    19 |
| Laravel modules              |   215 |
| Laravel business operations  |   765 |
| AI features                  |    17 |
| AI business operations       |    18 |
| Business tables              |   276 |
| Page and business API routes |  1248 |

## Start here

- [Documentation index](DOCUMENTATION_INDEX.md)
- [Product requirements](product/PRODUCT_REQUIREMENTS.md)
- [System architecture](architecture/SYSTEM_ARCHITECTURE.md)
- [Architecture decisions](architecture/ARCHITECTURE_DECISIONS.md)
- [Route registry](api/ROUTE_REGISTRY.md)
- [Page register](applications/PAGE_REGISTER.csv)
- [Business operation registry](api/registry/business-operations.json)
- [Database schema](database/DATABASE_SCHEMA.md)
- [Data dictionary](database/data-dictionary.json)
- [Production topology](infrastructure/PRODUCTION_TOPOLOGY.md)
- [Decision register](governance/DECISION_REGISTER.csv)
- [Development guide](development/DEVELOPMENT_GUIDE.md)
- [Documentation audit](verification/DOCUMENTATION_AUDIT.md)
- [Implementation status](verification/IMPLEMENTATION_STATUS.md)
- [Open gaps](verification/OPEN_GAPS.md)

The existing full-product registry controls scope; earlier approvals remain preserved. New recommendations require approval. Candidate DTOs, page bindings, physical schema, clinical policy, and deployment configurations require reconciliation and executable proof. No real healthcare data or unsafe operation until appropriate release gates pass. No demo data, fake successful transactions, generic unauthorized CRUD, or autonomous clinical AI in production.

## Navigation and page contracts

- [Navigation boundary policy](navigation/BOUNDARY_POLICY.md)
- [Navigation edge inventory](navigation/NAVIGATION_EDGES.csv)
- Page contracts: [web](page-contracts/web/), [account](page-contracts/account/), [portal](page-contracts/portal/), [provider](page-contracts/provider/), and [admin](page-contracts/admin/)

Navigation and page contracts are design references. They do not approve routes, workflows, permissions, or production behavior. Reconcile them with the registered routes, product requirements, and approved architecture before implementation.

## Enterprise registry

- [Enterprise registry README](enterprise-registry/README.md)
- [Enterprise architecture standard](enterprise-registry/docs/01-architecture-standard.md)

Treat registry content according to its recorded status and provenance. Candidate mappings and generated inventories are not evidence that a feature is implemented or approved.

## Verification and release gaps

Use source code, actual tests, and current verification evidence to distinguish implemented behavior from planned inventory. Documentation alone does not establish authorization, clinical safety, or release readiness. There is no separate consolidated `FINAL_V1_0.md`.
