# SwasthoLink — Full Project Idea

**Document:** Product vision and long-term scope  
**Revision:** 2026-12-13 | Consolidated working vision  
**Status:** Conceptual product portfolio; not a claim of implementation or regulatory approval.  
**Companion:** [MVP_SCOPE.md](MVP_SCOPE.md)

## 1. Executive summary

SwasthoLink is a Bangladesh-focused connected and interoperable healthcare ecosystem designed to link individuals, healthcare professionals, healthcare organizations, service providers and external health information systems through a unified digital experience. It is not merely a doctor directory, appointment marketplace, hospital management system or AI chatbot. Its central purpose is continuity of healthcare: enabling people to discover care, establish trusted relationships, manage longitudinal health information and share relevant records with authorized participants.

**Proposed positioning:** Healthcare. Better Connected.

The full vision combines a healthcare discovery gateway, patient-owned experience, professional and institutional workspaces, consent-aware clinical information exchange, coordinated service delivery and assistive intelligence. The platform does not replace clinicians, emergency services, health authorities or existing institutional systems.

## 2. Problem and opportunity

The product addresses fragmentation as a design problem: disconnected records, repeated information collection, difficulty finding suitable providers, fragmented referrals, limited visibility of patient history, and inconsistent exchange between institutions. These are problem hypotheses for discovery and user research, not quantified findings about Bangladesh.

| Problem                            | Proposed response                                                                     |
| ---------------------------------- | ------------------------------------------------------------------------------------- |
| Fragmented healthcare discovery    | Search across professionals, organizations, specialties, services, tests and packages |
| Discontinuous patient information  | Longitudinal Health Profile, Timeline, Graph and Passport                             |
| Weak continuity between providers  | Explicit patient connections and controlled record sharing                            |
| Disconnected institutional systems | Consent-aware interoperability adapters and exchange workflows                        |
| Difficult-to-understand records    | Assistive summaries and explanations with source references                           |
| Unclear responsibility and trust   | Verification, scoped workspaces, audit and governance                                 |

## 3. Mission, principles and boundaries

- Patient-first continuity, accessibility and understandable experiences.
- One identity with distinct participation contexts; avoid separate accounts for each role.
- Explicit separation of professional identity, organization membership, workspace authority and patient access.
- Connection does not grant clinical data access; authorization and consent are separate decisions.
- Data minimization, provenance, purpose limitation and auditability.
- Interoperability complements existing systems rather than requiring their replacement.
- AI supports understanding and clinician review; it does not independently diagnose, prescribe or authorize access.
- Do not present unverified providers, availability, costs, security certifications or clinical claims as confirmed facts.

## 4. Users and participants

| Participant                                  | Primary goals                                                                                          |
| -------------------------------------------- | ------------------------------------------------------------------------------------------------------ |
| Individuals and patients                     | Discover care, manage health information, connect with providers, control sharing                      |
| Authorized family members and caregivers     | Support care within delegated authority                                                                |
| Healthcare professionals                     | Manage professional identity, patients, encounters and authorized clinical information                 |
| Healthcare organizations and facilities      | Manage teams, services, workspaces, operations and integrations                                        |
| Diagnostics and pharmacy participants        | Coordinate tests, results, medication and related services where authorized                            |
| External health systems and partners         | Exchange approved data through governed integrations                                                   |
| Platform administrators                      | Verify participants, manage catalogues and monitor platform operations without blanket clinical access |
| Public health and institutional stakeholders | Future approved reporting and coordination with appropriate governance                                 |

## 5. Full product portfolio

The following twelve named product areas form the conceptual portfolio. Descriptions below are consolidated working definitions; they are not a verbatim reconstruction of every historical decision register. Products are capability boundaries, not twelve deployable applications.

| Product                  | Long-term purpose                         | Representative capabilities                                                                                    |
| ------------------------ | ----------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| SwasthoLink Health       | Personal and family health continuity     | Profile, timeline, graph, passport, records, family access, sharing                                            |
| SwasthoLink Professional | Professional identity and participation   | Professional profiles, credentials, verification, practice affiliation                                         |
| SwasthoLink Structure    | Healthcare organizational structure       | Organizations, facilities, departments, memberships, workspaces and organizational relationships               |
| SwasthoLink Provider     | Provider-side healthcare operations       | Patient directory, encounters, clinical records, diagnostics, prescriptions and practice workflows             |
| SwasthoLink Care         | Coordinated delivery of care              | Appointments, consultations, referrals, care coordination and follow-up                                        |
| SwasthoLink Response     | Coordinated urgent and emergency response | Emergency assistance pathways, response coordination and appropriate escalation; future validated integrations |
| SwasthoLink Access       | Healthcare discovery and access           | Directories, search, services, tests, packages and navigation to care                                          |
| SwasthoLink Finance      | Healthcare financial workflows            | Billing, payments, coverage and claims coordination, subject to applicable rules and partner contracts         |
| SwasthoLink Supply       | Healthcare supply ecosystem               | Product and supplier discovery, procurement, inventory and supply coordination                                 |
| SwasthoLink Connect      | Governed health information exchange      | External systems, connections, transformation, synchronization and exchange monitoring                         |
| SwasthoLink Intelligence | Assistive healthcare intelligence         | Record explanation, summaries, retrieval, document processing and reviewed clinical assistance                 |
| SwasthoLink Network      | Cross-participant ecosystem foundation    | Trusted relationships, participation, network coordination and shared ecosystem capabilities                   |

The conceptual portfolio is retained in full even when particular products are deferred from the hackathon. Historical blueprint consolidation and approval status should be reconciled against original decision records before formal product sign-off.

## 6. Signature capabilities

### Health Profile

A structured personal health overview, with source and freshness context, not a substitute for a clinical assessment. Separate self-reported information from clinician-authored and imported records.

### Health Timeline

A chronological view of encounters, diagnostic results, observations, prescriptions and other authorized events. Preserve clinical event dates separately from ingestion and update timestamps.

### Health Graph

A navigable view of relationships among authorized health entities and records. Graph edges represent documented relationships; they do not establish causation or diagnosis. A graph visualization does not require a separate graph database for the MVP.

### Health Passport

A portable, purpose-specific summary of selected health information. Sharing requires appropriate access authorization, expiry, revocation and audit. It is not a government identity document or universal medical certification.

### Connections

Explicit relationships between patients, professionals, organizations and authorized participants. Requests, acceptance and disconnection are distinct from grants of record access. External system connections are a separate interoperability concept.

### Interoperability

System registration, authorized connections, exchange, mapping, validation, provenance and synchronization. FHIR is an exchange representation, not necessarily the internal business model. Support for a format must not be advertised as full standards conformance without testing.

### AI Copilot

Assistive explanations, summaries and retrieval over explicitly authorized context; source-aware outputs, uncertainty, safe refusals and human review. No autonomous medical decisions.

## 7. Illustrative end-to-end journeys

1. **Discovery to care:** visitor searches the public catalogue, selects a professional or organization, enters centralized Account when an authenticated operation is required, and proceeds to an appropriate care workflow.
2. **Connected care:** patient requests or accepts a provider connection, independently grants access to selected records, provider reviews within an authorized workspace, and records are updated with provenance and audit.
3. **Information exchange:** authorized organization establishes a system connection, receives validated data, reconciles patient identity, maps records, and reports exchange outcomes. Failed or ambiguous records are rejected or quarantined rather than silently merged.
4. **Intelligence:** patient requests an explanation of an authorized report; Laravel resolves access and sends minimal relevant context to the private AI service; the response returns with sources, limitations and appropriate review guidance.

## 8. Application experiences

| App        | Audience and ownership                                                                             |
| ---------- | -------------------------------------------------------------------------------------------------- |
| `web`      | Public website, six-category discovery, profiles, platform information and ecosystem entry         |
| `account`  | Central login, registration, identity, onboarding, account security and participation              |
| `portal`   | Personal and family health, appointments, connections, consent, sharing and intelligence           |
| `provider` | Professional and organization workspaces, patients, clinical workflows, integrations and analytics |
| `admin`    | Restricted platform governance, verification, catalogues, audit and operational monitoring         |

Public discovery does not expose private clinical records. Protected actions require server-validated identity, relevant workspace or patient scope and appropriate authority. Admin access is not unrestricted access to medical records.

## 9. Technical direction

The current working direction is a polyglot monorepo with five Next.js applications, a Laravel modular business API, private FastAPI intelligence service, PostgreSQL persistence and REST/OpenAPI contracts. Redis may support queues and caching where needed. Shared packages cover UI, API client, contracts, auth, permissions and engineering configuration. TypeScript and ESLint are separate workspaces within the `config/` grouping directory.

The full vision does not mandate additional microservices or infrastructure solely because the product portfolio expands. Prefer modular boundaries, audited transactions and incremental integration. The Laravel domain vocabulary may evolve beyond the MVP's 13 domains; the 47-module list in the companion document is not the full product catalogue.

## 10. Trust, privacy, safety and governance

- Server-side object-level authorization, tenant and workspace isolation, consent checks and least privilege.
- Secure authentication and session lifecycle; no fabricated authenticated state.
- Audit relevant reads, writes, grants, revocations, exports and exchange activity without exposing secrets or unnecessary clinical information in logs.
- Record provenance, source identifiers, versioning and reconciliation; prevent unsafe automatic patient merges.
- Encryption in transit and appropriate storage controls; backups, recovery and incident response before production.
- Provider verification workflow with evidence and review; distinguish pending, verified, rejected and expired status.
- Accessibility and understandable content; current MVP excludes locale/i18n routing and packages, without establishing a permanent language policy for the full product.
- Clinical review, privacy assessment, legal assessment for applicable Bangladesh requirements and partner agreements before handling real patient data. No claim of legal or standards compliance is made here.

## 11. Long-term roadmap (proposed, not a delivery promise)

| Stage                         | Outcome                                                                                                |
| ----------------------------- | ------------------------------------------------------------------------------------------------------ |
| Hackathon                     | Demonstrate a synthetic connected-care vertical slice with meaningful consent and interoperability     |
| Pilot readiness               | Complete authentication, data model, security tests, clinical review and limited approved integrations |
| Connected provider operations | Expand clinical, diagnostic and care coordination workflows with validated participants                |
| Ecosystem expansion           | Add finance, supply, response and broader network capabilities after governance and partner validation |
| Continuous improvement        | Assess quality, accessibility, interoperability, reliability and user outcomes                         |

## 12. Success measures and business assumptions

Potential evaluation measures: successful discovery-to-profile journeys, time to retrieve relevant authorized records, correct sharing and revocation behavior, exchange acceptance/rejection rates, provenance completeness, AI citation accuracy and user comprehension. Establish baselines before setting numerical targets.

Potential future sustainability models include institution subscriptions, integration/support services and transparent marketplace services. No pricing, revenue forecast, commercial agreement or payment model is approved by this document.

## 13. Documentation provenance and limitations

This document consolidates the project conversation's twelve-product vision, signature capabilities and current architecture direction. It is not an exhaustive export of the historical decision register. The current repository README and architecture documents were inspected in `swastholink-mvp-complete-structure.zip`; some older descriptions conflict with the later nested configuration decision and removal preference for infrastructure/scripts. The companion MVP document distinguishes target decisions from repository evidence. No project source code was changed while creating these documents.
