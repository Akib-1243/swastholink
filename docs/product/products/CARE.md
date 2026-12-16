# SwasthoLink Care

## Preserved product requirements

Owning/participating domains: CareDelivery, Clinical. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: CareDelivery: Appointments, CareCoordination, CareEnrollment, CareEpisodes, CareEscalations, CarePrograms, CareTasks, CareTransitions, CareVisits, Caregivers, Consultations, FollowUps, HomeCare, MedicationSupport, PatientEngagement, Rehabilitation, Scheduling, Telehealth; Clinical: Allergies, CarePlans, ClinicalDecisionSupport, ClinicalDocuments, ClinicalNotes, Conditions, Diagnoses, Encounters, Immunizations, Observations, PatientRecords, Procedures, Referrals.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Patient / scheduler / care professional.

**Workflow:** Discover care offering; request appointment; reserve slot; confirm; complete or cancel; coordinate follow-up.

**Acceptance:** Prevent double booking; distinguish requested from confirmed; preserve cancellation and refund evidence.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
