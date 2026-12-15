# Web — page completion register

Source-derived page requirements remain in [application specification](../WEB_SPECIFICATION.md). Machine-readable [page records](pages.json) retain source sections, fields/actions, access and candidate API links. Literal segment matches are search suggestions only, not authorization or approved bindings. Each page requires approved exact fields, validations, action transitions, API binding, permission and tests before release.

| ID            | Mounted path                               | Candidate read operations (unapproved)      |
| ------------- | ------------------------------------------ | ------------------------------------------- |
| SL-PG-WEB-001 | `/`                                        | Unresolved; static or API decision required |
| SL-PG-WEB-002 | `/about`                                   | Unresolved; static or API decision required |
| SL-PG-WEB-003 | `/careers`                                 | Unresolved; static or API decision required |
| SL-PG-WEB-004 | `/careers/[slug]`                          | Unresolved; static or API decision required |
| SL-PG-WEB-005 | `/contact`                                 | Unresolved; static or API decision required |
| SL-PG-WEB-006 | `/cookies`                                 | Unresolved; static or API decision required |
| SL-PG-WEB-007 | `/faq`                                     | Unresolved; static or API decision required |
| SL-PG-WEB-008 | `/help`                                    | Unresolved; static or API decision required |
| SL-PG-WEB-009 | `/help/[slug]`                             | Unresolved; static or API decision required |
| SL-PG-WEB-010 | `/how-it-works`                            | Unresolved; static or API decision required |
| SL-PG-WEB-011 | `/news`                                    | Unresolved; static or API decision required |
| SL-PG-WEB-012 | `/news/[slug]`                             | Unresolved; static or API decision required |
| SL-PG-WEB-013 | `/organizations`                           | SL-API-430, SL-API-431                      |
| SL-PG-WEB-014 | `/organizations/[organizationType]`        | SL-API-430, SL-API-431                      |
| SL-PG-WEB-015 | `/organizations/[organizationType]/[slug]` | SL-API-430, SL-API-431                      |
| SL-PG-WEB-016 | `/packages`                                | SL-API-438, SL-API-439                      |
| SL-PG-WEB-017 | `/packages/[slug]`                         | SL-API-438, SL-API-439                      |
| SL-PG-WEB-018 | `/partners`                                | Unresolved; static or API decision required |
| SL-PG-WEB-019 | `/privacy`                                 | Unresolved; static or API decision required |
| SL-PG-WEB-020 | `/professionals`                           | SL-API-428, SL-API-429                      |
| SL-PG-WEB-021 | `/professionals/[profession]`              | SL-API-428, SL-API-429                      |
| SL-PG-WEB-022 | `/professionals/[profession]/[slug]`       | SL-API-428, SL-API-429                      |
| SL-PG-WEB-023 | `/search`                                  | Unresolved; static or API decision required |
| SL-PG-WEB-024 | `/services`                                | SL-API-434, SL-API-435                      |
| SL-PG-WEB-025 | `/services/[slug]`                         | SL-API-434, SL-API-435                      |
| SL-PG-WEB-026 | `/specialties`                             | SL-API-432, SL-API-433                      |
| SL-PG-WEB-027 | `/specialties/[slug]`                      | SL-API-432, SL-API-433                      |
| SL-PG-WEB-028 | `/terms`                                   | Unresolved; static or API decision required |
| SL-PG-WEB-029 | `/tests`                                   | SL-API-436, SL-API-437                      |
| SL-PG-WEB-030 | `/tests/[slug]`                            | SL-API-436, SL-API-437                      |
