# SwasthoLink Health

## Preserved product requirements

Owning/participating domains: PersonalHealth, Clinical, Privacy. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: PersonalHealth: FamilyHealth, HealthGraph, HealthMonitoring, HealthPassport, HealthProfiles, HealthTimeline, MaternalHealth, PreventiveHealth; Clinical: Allergies, CarePlans, ClinicalDecisionSupport, ClinicalDocuments, ClinicalNotes, Conditions, Diagnoses, Encounters, Immunizations, Observations, PatientRecords, Procedures, Referrals; Privacy: AccessGrants, ConsentManagement, DataRetention, DataSubjectRequests, PrivacyPreferences, RecordSharing.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Patient / authorized delegate.

**Workflow:** Review health timeline; submit patient-originated data with provenance; receive signed clinical results; grant or revoke scoped sharing.

**Acceptance:** Prevent cross-patient disclosure; distinguish patient-entered and clinician-verified data; verify revocation across document views.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
