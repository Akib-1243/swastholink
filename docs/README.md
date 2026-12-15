# SwasthoLink — Full Product Master Documentation v1.0

**Full healthcare product target; no reduced MVP scope.** This v1.0 specification defines the intended product scope; it is not a completed implementation, approved clinical protocol or production certification.

`/api/v1` is the HTTP API route namespace, not a separate product version. The v1.0 label identifies the full-product specification baseline, not a release claim.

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
- [Architecture](architecture/SYSTEM_ARCHITECTURE.md)
- [Route registry](api/ROUTE_REGISTRY.md)
- [Page register](applications/PAGE_REGISTER.csv)
- [Business operation registry](api/registry/business-operations.json)
- [Data dictionary](database/data-dictionary.json)
- [Production topology](infrastructure/PRODUCTION_TOPOLOGY.md)
- [Decision register](governance/DECISION_REGISTER.csv)
- [Verification audit](verification/DOCUMENTATION_AUDIT.md)
- [Remaining gaps](verification/OPEN_GAPS.md)
  The existing full-product registry controls scope; earlier approvals remain preserved. New recommendations require approval. Candidate DTOs, page bindings, physical schema, clinical policy and deployment configurations require reconciliation and executable proof. No real healthcare data or unsafe operation until appropriate release gates pass. No demo data, fake successful transactions, generic unauthorized CRUD or autonomous clinical AI in production.
