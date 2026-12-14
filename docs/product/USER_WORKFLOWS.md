# SwasthoLink — User Workflows

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Main hackathon journey

| Step | Actor / surface      | Operation                                             | Expected outcome                             |
| ---- | -------------------- | ----------------------------------------------------- | -------------------------------------------- |
| 1    | Guest / Web          | Search cardiology and filter                          | Public synthetic profiles only               |
| 2    | Patient / Account    | Sign in and select participation                      | Valid session; return to intended app        |
| 3    | Patient / Portal     | Request connection                                    | Pending, no record access                    |
| 4    | Provider / workspace | Accept connection                                     | Connected, still no record grant             |
| 5    | Patient / Portal     | Explicit consent to selected records                  | Scoped active grant and audit                |
| 6    | Provider             | Read permitted record, create encounter if authorized | Clinical record with provenance              |
| 7    | Integration service  | Import synthetic FHIR diagnostic report               | One mapped result and exchange receipt       |
| 8    | Patient / Portal     | Open Profile, Timeline, Graph, Passport               | Authorized projections reflect result        |
| 9    | Patient / Portal     | Ask AI to explain report                              | Grounded labelled answer or explicit failure |
| 10   | Patient              | Revoke consent                                        | Subsequent provider read denied              |
| 11   | Admin                | Review verification and audit                         | Metadata only, no unnecessary PHI            |

## Alternate paths

Unauthenticated user redirects to Account with allowlisted return path; invalid handoff denied. Provider rejects request; patient sees terminal state and can start new request only under approved policy. Consent denied/expired means no data. Unknown external patient mapping quarantines exchange; reviewer resolves mapping via approved workflow. Duplicate exchange returns prior outcome. AI unavailable displays labelled failure or deterministic demo, not fake model output. A share token expires or revokes; resolve returns concealed failure. Appointment P1: patient selects available slot, server locks it, confirms or returns conflict; cancellation respects lifecycle. Family P1: relationship request and explicit delegated scopes, not shared password. Full Finance, Supply, Response journeys require separate approved operational rules.

## UX acceptance

Each transition has actor, preconditions, confirmation, loading, successful state, error/retry behavior and audit reference. No UI-only simulated success. Keep separate accounts/workspaces for demo and test denial from a second unauthorized participant.
