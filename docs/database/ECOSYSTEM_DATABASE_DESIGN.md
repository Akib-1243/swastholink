# SwasthoLink ecosystem database design

Status: **design for the owner to review** (19 December 2026). It describes the whole product,
not only the MVP. No migration was written or run.

- **Every table, column, type, rule and index** is in [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md)
  and its machine-readable copy [data-dictionary.json](data-dictionary.json). That stays the one
  source of truth.
- **This document** explains how the pieces fit together: who the actors are, which domain
  holds what, how patient, doctor and organization connect, what the 19 December review added
  and why, and one ERD per domain.
- **The MVP slice** is in [MVP_DATABASE_DESIGN.md](MVP_DATABASE_DESIGN.md).

## At a glance

|                                                 |                                                       Count |
| ----------------------------------------------- | ----------------------------------------------------------: |
| Domains                                         |                                                          19 |
| Backend modules                                 |                                                         215 |
| Tables                                          |                                                         327 |
| Tables with a migration in `services/api` today |         190 (many with only part of their designed columns) |
| Tables with no migration yet                    |       137, including 44 of the 47 new ones from this review |
| Tables added in this review                     | 50 (47 new, 3 that were migrated but missing from the list) |
| Existing tables given new columns               |                                                          33 |

How it was checked:

1. All 327 tables were compared with the 52 migrations and every page of the five apps
   (`web` 30, `account` 39, `portal` 96, `provider` 199, `admin` 103).
2. Features were compared with doctor-booking and health-record platforms (Practo, Zocdoc,
   Doctolib, DocTime and other Bangladeshi services) and with the HL7 FHIR resource model
   (Patient, Practitioner, PractitionerRole, Location, HealthcareService, Schedule, Slot,
   Appointment, Encounter, Questionnaire, FamilyMemberHistory, Goal, Flag, Coverage and others).
3. Every link in the ERDs below is generated from a real foreign key in the dictionary, so the
   diagrams cannot drift from the schema.

## The actors

| Actor                  | Who                                                              | Main tables                                                                                                         | App        |
| ---------------------- | ---------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------- | ---------- |
| Visitor                | Anyone, not signed in                                            | public reads of `professionals`, `healthcare_facilities`, `specialties`, `service_offerings`, `healthcare_packages` | `web`      |
| Person                 | Anyone with an account                                           | `users`, `mfa_methods`, `devices`, `policy_acceptances`, `privacy_preferences`                                      | `account`  |
| Patient                | A person receiving care, or a family member they manage          | `patients`, `patient_records`, `health_profiles`, `consent_grants`                                                  | `portal`   |
| Family member or carer | Someone acting for a patient                                     | `patient_relationships`, `family_members`, `patient_delegates`, `caregiver_assignments`                             | `portal`   |
| Professional           | Doctor, nurse, pharmacist, therapist, lab specialist             | `professionals`, `professional_credentials`, `professional_qualifications`, `schedules`                             | `provider` |
| Organization           | Hospital, clinic, diagnostic center, pharmacy, ambulance service | `organizations`, `healthcare_organizations`, `healthcare_facilities`, `workspaces`                                  | `provider` |
| Staff member           | Someone working inside an organization's workspace               | `memberships`, `membership_roles`                                                                                   | `provider` |
| Platform admin         | SwasthoLink team                                                 | `user_roles`, `verification_requests`, `audit_events`, `feature_flags`                                              | `admin`    |
| Outside system         | Another hospital system, lab machine or insurer                  | `external_systems`, `system_connections`, `exchange_transactions`                                                   | —          |

## How everything connects

| Question                                            | Answer                                                                                                                                                                                                                                                                                                                                                                      |
| --------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| What is a workspace?                                | The unit that owns data and staff: a doctor's own practice or an organization. Almost every row has a `workspace_id`, and every query filters by it first. People get into a workspace through `memberships`.                                                                                                                                                               |
| How does a patient find a doctor?                   | Published `professionals` with a valid credential, their `professional_specialties`, `professional_qualifications` and photo. Their chambers are `professional_affiliations` → `healthcare_facilities` (with `facility_hours`, `geo` for distance, `facility_amenities`). Words like "heart" reach Cardiology through `search_synonyms`.                                    |
| How does booking work?                              | A doctor's `schedules` (one per chamber and visit mode) have weekly `schedule_rules` and `schedule_exceptions`; together they produce `schedule_slots`. The fee is in `consultation_fees`. Booking a slot creates an `appointment`. If nothing is free, the patient joins `waitlist_entries`. A pre-visit form is a `questionnaire_response`.                               |
| How do patient and doctor stay linked?              | Three separate links. An `appointment` is one visit. A `patient_connection` is the ongoing care relationship. A `consent_grant` is the permission to read records, and it can be revoked at any time. A connection never grants access by itself.                                                                                                                           |
| What happens in the visit?                          | The appointment becomes a `consultation` (and a `telehealth_session` for video) and an `encounter`. The encounter holds `clinical_notes`, `observations`, `diagnoses`, `procedures`, `immunizations`, `prescriptions` and `diagnostic_orders`. All of them hang off `patient_records`, which the patient owns.                                                              |
| How does a doctor belong to a hospital?             | Through `professional_affiliations` (owner, employee or visiting) to a `healthcare_facility`, and through `memberships` to the hospital's workspace for staff access. One doctor can have many chambers.                                                                                                                                                                    |
| How does a patient use a hospital, lab or pharmacy? | The organization publishes `service_offerings`, `test_offerings` and `healthcare_packages` (shown through `listings`). The patient places `access_orders` or `bookings`; a pharmacy order needs an accepted `order_prescription`; home delivery or home sample collection uses `fulfilment_mode` and the patient's address. Payment goes through `invoices` and `payments`. |
| Who can see a patient's records?                    | Only someone with an active `consent_grant` that covers the record (`consent_scopes`), checked by Laravel on every read. Emergencies use `break_glass_accesses`, which are audited and reviewed. A family member acts through `patient_relationships` with the patient's approval.                                                                                          |
| How are files and pictures kept?                    | Every file is a `documents` row in private storage. Public pictures (doctor photo, logo, cover, facility gallery, article images) are `media_assets` that point at a document and must be published. Medical files are never public.                                                                                                                                        |
| How do outside systems connect?                     | `external_systems` and `system_connections`; every exchange is an `exchange_transaction`, and outside patients are matched through `external_patient_mappings` after a human review (`patient_match_reviews`).                                                                                                                                                              |
| Where does AI fit?                                  | AI only reads what Laravel gives it for one request (`ai_requests`, `ai_request_sources`) and returns `ai_outputs` that a person reviews (`ai_reviews`). It never writes to the record. It stays off until the workflow and model are verified.                                                                                                                             |

## What this review added, and why

| Need (from pages and research)                                                                                                                         | Added                                                                                                                                                                                     | Where                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------- |
| A full doctor profile: degrees, awards, memberships, languages, years of practice, photo, optional gender, public registration number                  | `professional_qualifications`, `professional_achievements`; columns on `professionals`                                                                                                    | HealthcareNetwork                     |
| Opening hours, "open now", 24-hour facilities, amenities filter, photo gallery, website, nearby search                                                 | `facility_hours`, `facility_amenities`, `facility_media`; `open_24_hours`, `email`, `website_url`, `geo` on `healthcare_facilities`; `geo` on `locations`                                 | HealthcareNetwork                     |
| Specialty pages, sub-specialties, icons                                                                                                                | `description`, `icon_key`, `parent_id`, `position` on `specialties`                                                                                                                       | HealthcareNetwork                     |
| Fees per chamber and visit type, with a free or cheaper follow-up window                                                                               | `consultation_fees`                                                                                                                                                                       | CareDelivery                          |
| Earlier-slot waiting list                                                                                                                              | `waitlist_entries`                                                                                                                                                                        | CareDelivery                          |
| Pre-visit intake, screening and satisfaction forms (FHIR Questionnaire)                                                                                | `questionnaires`, `questionnaire_items`, `questionnaire_responses`, `questionnaire_answers`                                                                                               | CareDelivery                          |
| Ratings by topic (wait time, explanation, value) and anonymous reviews                                                                                 | `review_aspects`; `display_anonymous` on `reviews`                                                                                                                                        | HealthcareAccess                      |
| Saved doctors and places                                                                                                                               | `saved_providers`                                                                                                                                                                         | HealthcareAccess                      |
| Coupon use that cannot exceed its limit                                                                                                                | `promotion_redemptions`                                                                                                                                                                   | HealthcareAccess                      |
| Pharmacy orders with a prescription check, home delivery, home sample collection                                                                       | `order_prescriptions`; `fulfilment_mode`, `delivery_address_id`, time window on `access_orders`                                                                                           | HealthcareAccess                      |
| The patient's own health summary: blood group, lifestyle                                                                                               | `health_profiles` (the HealthProfiles module had no table)                                                                                                                                | PersonalHealth                        |
| Family medical history (FHIR FamilyMemberHistory)                                                                                                      | `family_health_histories`                                                                                                                                                                 | PersonalHealth                        |
| Health goals, connected devices and apps                                                                                                               | `health_goals`, `health_data_sources`; `source_id` on `health_measurements`                                                                                                               | PersonalHealth                        |
| Medicine reminders and whether they were taken                                                                                                         | `medication_reminders`, `medication_intake_logs`                                                                                                                                          | PersonalHealth                        |
| Medicines taken that were not prescribed here (FHIR MedicationStatement)                                                                               | `medication_statements`                                                                                                                                                                   | MedicationManagement                  |
| Vaccination schedule reminders (national EPI)                                                                                                          | `immunization_recommendations`                                                                                                                                                            | Clinical                              |
| Record warnings clinicians must see (FHIR Flag)                                                                                                        | `patient_alerts`                                                                                                                                                                          | Clinical                              |
| Blood donor register for blood requests                                                                                                                | `blood_donors`                                                                                                                                                                            | HealthcareOperations                  |
| Proof of which terms and privacy notice a person accepted                                                                                              | `policy_acceptances`                                                                                                                                                                      | Platform                              |
| Editable notification texts                                                                                                                            | `notification_templates`                                                                                                                                                                  | SharedServices                        |
| Everyday words that find the right specialty, service or test                                                                                          | `search_synonyms`                                                                                                                                                                         | SharedServices                        |
| Insurance filter: which insurers a provider accepts                                                                                                    | `provider_insurance_acceptances`                                                                                                                                                          | Finance                               |
| Health membership plans (family, yearly check-up, corporate)                                                                                           | `subscription_plans`, `subscriptions`, `subscription_members`                                                                                                                             | Finance                               |
| Refund credit and referral rewards (non-cash only)                                                                                                     | `wallet_accounts`, `wallet_entries`, `referral_codes`, `referral_redemptions`                                                                                                             | Finance                               |
| Public health Q&A answered by verified doctors                                                                                                         | `health_questions`, `health_answers`                                                                                                                                                      | ContentManagement                     |
| Picture purpose and size                                                                                                                               | `purpose`, `width_px`, `height_px` on `media_assets`; `logo_media_id`, `cover_media_id` on `provider_profiles`                                                                            | ContentManagement / HealthcareNetwork |
| Doctor and organization verification: evidence files and each check the reviewer made                                                                  | `verification_request_documents`, `verification_checks`; subject, expiry and note on `verification_requests`; `issuing_country`, `issued_on`, `verified_by` on `professional_credentials` | Platform                              |
| Hospital quality badges (JCI, ISO 15189)                                                                                                               | `accreditations`                                                                                                                                                                          | HealthcareNetwork                     |
| Organization legal and contact details, DGHS and drug licences                                                                                         | columns on `organizations` and `healthcare_organizations`                                                                                                                                 | Platform / HealthcareNetwork          |
| Sort and filter by rating without recounting                                                                                                           | `rating_summaries`; subject columns on `reviews`                                                                                                                                          | HealthcareAccess                      |
| One-tap bKash, Nagad or card payment, without storing card numbers                                                                                     | `payment_methods` (gateway tokens only)                                                                                                                                                   | Finance                               |
| A doctor's reusable prescriptions (for example "Adult fever")                                                                                          | `prescription_templates`, `prescription_template_items`                                                                                                                                   | MedicationManagement                  |
| Lab report rows and normal ranges by age and sex (CBC, lipid profile)                                                                                  | `test_components`, `test_reference_ranges`; signer, verifier and PDF on `diagnostic_reports`                                                                                              | Diagnostics                           |
| Package page: summary, cover, "you save", age and gender, validity, home collection                                                                    | columns on `healthcare_packages`                                                                                                                                                          | HealthcareAccess                      |
| Chamber serial number and the fee shown at booking                                                                                                     | `serial_number`, `consultation_fee_id`, `fee_minor` on `appointments`                                                                                                                     | CareDelivery                          |
| Complete clinical entries: note type, signing and amendment; allergy and condition category, severity and verification; encounter status and complaint | columns on `clinical_notes`, `allergies`, `conditions`, `encounters`, `consultations`                                                                                                     | Clinical / CareDelivery               |
| Bed types (cabin, ICU, NICU)                                                                                                                           | `bed_type`, `label` on `beds`                                                                                                                                                             | HealthcareOperations                  |
| Hospitals found by specialty, department details                                                                                                       | `specialty_id` and contact columns on `departments`                                                                                                                                       | Platform                              |
| Medicine orders priced and ordered like services                                                                                                       | `product_id` on `service_prices` and `access_order_items`                                                                                                                                 | Finance / HealthcareAccess            |
| Push notifications, invitation roles, insurer contacts, article topics, patient registration fields                                                    | columns on `devices`, `membership_invitations`, `insurers`, `articles`, `patients`                                                                                                        | several                               |
| Tables already migrated but missing from the list                                                                                                      | `family_members`, `patient_delegates`, `ai_workflow_definitions`                                                                                                                          | PersonalHealth / Intelligence         |

Two overlaps to resolve when migrating: `family_members` with `patient_contacts`, and
`patient_delegates` with `patient_relationships`. The code uses the first of each today; the
schema's design is the second. Merge each pair in one migration.

## Verifying doctors and organizations

Nothing is shown in public search until it is verified. The flow uses
`verification_requests`, `verification_request_documents` and `verification_checks`.

| Who                                 | Evidence (`document_kind`)                                                                      | Checks (`check_code`)                                                                                         |
| ----------------------------------- | ----------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- |
| Doctor or dentist                   | `national_id`, `bmdc_certificate`, `degree_certificate`                                         | `registry_lookup` on the BMDC register, `name_match`, `photo_match`, `document_authentic`, `duplicate_search` |
| Nurse or midwife                    | `national_id`, `bnmc_certificate`                                                               | `registry_lookup` (BNMC), `name_match`, `document_authentic`                                                  |
| Pharmacist                          | `national_id`, `pharmacy_council_certificate`                                                   | `registry_lookup` (Pharmacy Council), `name_match`                                                            |
| Hospital, clinic, diagnostic centre | `dghs_license`, `trade_license`, `tin_certificate`, `owner_national_id`, `authorization_letter` | `license_valid`, `address_confirmed`, `phone_confirmed`, `document_authentic`                                 |
| Pharmacy                            | `drug_license`, `trade_license`, `owner_national_id`                                            | `license_valid`, `address_confirmed`                                                                          |
| Family member acting for a patient  | `national_id` or birth registration of both                                                     | `name_match`, `document_authentic`                                                                            |

1. The applicant uploads files; each is a private `documents` row linked by
   `verification_request_documents`. Only the applicant and reviewers can open them.
2. A reviewer (never the applicant) records each check in `verification_checks`.
3. Approval needs every required check to pass. It sets `professional_credentials.verified_at`
   or the organization's status, and the profile can then be published.
4. `verification_requests.expires_on` holds the earliest licence expiry. Before that date the
   owner is reminded; after it the profile leaves public search until it is renewed.
5. Every decision is in `audit_events`. Rejected files stay for the audit trail.

## Search, filters and "near me"

| Filter or feature                         | Where the data lives                                                                                                                               | Index                                             |
| ----------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------- |
| Name search, with spelling mistakes       | `professionals.public_name`, `healthcare_facilities.name`, `specialties.name`, `service_catalog.name`, `test_catalog.name`, `search_synonyms.term` | `pg_trgm` trigram                                 |
| Specialty, sub-specialty                  | `professional_specialties`, `specialties.parent_id`                                                                                                | FK indexes                                        |
| Profession, organization type             | `professionals.profession_code`, `healthcare_organizations.organization_type`                                                                      | b-tree                                            |
| Division, district, area                  | `healthcare_facilities.area_id` → `administrative_areas` (parent chain)                                                                            | FK index                                          |
| Near me, sort by distance                 | `healthcare_facilities.geo`, `locations.geo`                                                                                                       | GiST (PostGIS)                                    |
| Available today, this week, soonest       | `schedule_slots` (`status = open`, `starts_at`)                                                                                                    | (professional_id, starts_at), (status, starts_at) |
| Fee range                                 | `consultation_fees` (current row)                                                                                                                  | (schedule_id, visit_type, effective_from)         |
| Video or in person                        | `schedules.visit_mode`                                                                                                                             | b-tree                                            |
| Doctor's language, gender (only if shown) | `professionals.language_codes`, `public_gender`                                                                                                    | GIN on the array, partial index                   |
| Experience                                | `professionals.practice_since_year`                                                                                                                | b-tree                                            |
| Rating                                    | average of published `reviews.rating`                                                                                                              | materialized summary, refreshed on review changes |
| Open now, 24 hours                        | `facility_hours`, `open_24_hours`                                                                                                                  | (facility_id, weekday)                            |
| Amenities (parking, ICU, pharmacy)        | `facility_amenities`                                                                                                                               | (amenity_code)                                    |
| Insurance accepted                        | `provider_insurance_acceptances`                                                                                                                   | (insurer_id, status)                              |
| Home collection, home delivery            | `test_offerings.home_collection`, `access_orders.fulfilment_mode`                                                                                  | b-tree                                            |

The browser asks for location only when the person presses "Near me". If they say no, they pick
an area instead. The location is used for that search only and is not stored.

## Reference data (seed rows)

These rows must exist before anyone uses the product. Lists marked _seeded_ are already in
`services/api/database/seeders`; the rest go into `master_data_entries` (namespace and code)
or their own catalog table. Administrators maintain them afterwards; old rows are retired,
never deleted.

| List                        | Table or namespace                       | Rows                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| --------------------------- | ---------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Roles                       | `roles` (_seeded_)                       | Platform Administrator, Verification Reviewer, Audit Reader, Patient, Workspace Owner, Workspace Member, Clinician; add Receptionist, Nurse, Pharmacist, Lab Technician, Billing Officer, Content Editor, Support Agent                                                                                                                                                                                                                                                     |
| Specialties                 | `specialties` (_seeded_, 19)             | Cardiology, Dentistry, Dermatology, Endocrinology, ENT, Gastroenterology, General Medicine, General Surgery, Gynaecology and Obstetrics, Nephrology, Neurology, Oncology, Ophthalmology, Orthopaedics, Paediatrics, Psychiatry, Pulmonology, Radiology, Urology; add Anaesthesiology, Haematology, Rheumatology, Hepatology, Neurosurgery, Plastic Surgery, Paediatric Surgery, Cardiac Surgery, Colorectal Surgery, Physical Medicine, Neonatology, Infertility, Nutrition |
| Services                    | `service_catalog` (_seeded_, 8)          | Dental Check-up, Eye Examination, General Consultation, Home Nursing, Physiotherapy Session, Specialist Consultation, Teleconsultation, Vaccination; add Health Check-up, Wound Dressing, Minor Surgery, Counselling, Diet Consultation, Ambulance                                                                                                                                                                                                                          |
| Tests                       | `test_catalog` (_seeded_, 9)             | CBC, Chest X-Ray, Serum Creatinine, ECG, Fasting Blood Sugar, HbA1c, Lipid Profile, TSH, Urine R/E; add whole-abdomen ultrasound, echocardiogram, CT, MRI, dengue NS1, SGPT, serum electrolytes, blood grouping                                                                                                                                                                                                                                                             |
| Professions                 | `professions`                            | doctor, dentist, nurse, midwife, pharmacist, physiotherapist, lab_technologist, radiographer, nutritionist, psychologist, paramedic                                                                                                                                                                                                                                                                                                                                         |
| Regulators                  | `professions.regulator_code`             | bmdc, bnmc, pharmacy_council, other                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| Organization types          | `organization_types`                     | hospital, clinic, diagnostic_center, pharmacy, ambulance_service, nursing_home, rehabilitation_center, blood_bank, telemedicine_provider, insurer                                                                                                                                                                                                                                                                                                                           |
| Administrative areas        | `administrative_areas`                   | 8 divisions, 64 districts, the upazilas and city corporation areas, from the official BBS geocodes                                                                                                                                                                                                                                                                                                                                                                          |
| Degrees                     | `degree`                                 | mbbs, bds, fcps, mcps, md, ms, mrcp, frcs, mph, dch, dgo, dlo, bsc_nursing, b_pharm, m_pharm, bpt                                                                                                                                                                                                                                                                                                                                                                           |
| Amenities                   | `facility_amenity`                       | parking, wheelchair_access, lift, pharmacy, cafeteria, prayer_room, icu, emergency, ambulance, atm, waiting_area, wifi                                                                                                                                                                                                                                                                                                                                                      |
| Accreditation bodies        | `accreditation_body`                     | jci, iso_15189, iso_9001, cap                                                                                                                                                                                                                                                                                                                                                                                                                                               |
| Blood groups                | fixed lists                              | A, B, AB, O; positive, negative                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| Relationships               | `relationship_type`                      | spouse, parent, child, sibling, grandparent, grandchild, guardian, other                                                                                                                                                                                                                                                                                                                                                                                                    |
| Languages                   | `language`                               | bn, en, hi, ar                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
| Visit modes and types       | fixed lists                              | in_person, video, home; first, follow_up, report_review                                                                                                                                                                                                                                                                                                                                                                                                                     |
| Payment methods             | `payments.method`                        | cash, bkash, nagad, rocket, card, bank_transfer, insurance, wallet_credit                                                                                                                                                                                                                                                                                                                                                                                                   |
| Document kinds              | `documents.document_type`                | prescription, lab_report, imaging_report, discharge_summary, referral_letter, vaccination_card, identity, licence, invoice, other                                                                                                                                                                                                                                                                                                                                           |
| Vaccines                    | `vaccine`, with the EPI schedule         | BCG, pentavalent (DPT-HepB-Hib), OPV, IPV, PCV, MR, TT/Td, HPV; optional typhoid, hepatitis A, influenza                                                                                                                                                                                                                                                                                                                                                                    |
| Notification templates      | `notification_templates`                 | booking confirmed, reminder 24 h and 1 h before, cancelled, rescheduled, report ready, prescription issued, payment received, refund issued, verification approved or rejected, licence expiring, consent requested, consent revoked                                                                                                                                                                                                                                        |
| Consent and policy versions | `consent_versions`, `policy_acceptances` | terms, privacy, cookies, telehealth, record-sharing consent; each with a release and SHA-256                                                                                                                                                                                                                                                                                                                                                                                |

## Pictures and files

| Picture or file                        | Table                                                                                               | Who sees it                         |
| -------------------------------------- | --------------------------------------------------------------------------------------------------- | ----------------------------------- |
| Doctor photo                           | `professionals.photo_media_id` → `media_assets`                                                     | Everyone, once published            |
| Organization logo and cover            | `provider_profiles.logo_media_id`, `cover_media_id`                                                 | Everyone, once published            |
| Facility gallery                       | `facility_media`                                                                                    | Everyone, once published            |
| Article, banner, Q&A images            | `media_assets` with `purpose`                                                                       | Everyone, once published            |
| Specialty and service icons            | `icon_key` (built-in icon, no upload)                                                               | Everyone                            |
| Credential and degree scans            | `professional_credentials.evidence_document_id`, `professional_qualifications.evidence_document_id` | The professional and admins         |
| Patient photo                          | `patient_profile_photos`                                                                            | The patient and consented providers |
| Reports, scans, prescriptions, uploads | `documents`                                                                                         | The patient and consented providers |
| Message attachments                    | `message_attachments` → `documents`                                                                 | Thread participants                 |

All files are in private storage. Public pictures are served through a Laravel route that only
returns published `media_assets`.

## Pages and the tables behind them

| App and pages                                                                                                                                                                   | Tables                                                                                                                                                |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- |
| `web`: home, search, professionals, organizations, specialties, services, tests, packages                                                                                       | HealthcareNetwork, HealthcareAccess, `schedule_slots`, `reviews`, `media_assets`, `search_synonyms`                                                   |
| `web`: about, how it works, help, FAQ, news, careers, legal                                                                                                                     | `content_pages`, `articles`, `job_openings`, `health_questions`, `contact_messages`                                                                   |
| `account`: sign up, sign in, MFA, devices, sessions, identity, invitations, onboarding                                                                                          | Platform: `users`, `account_tokens`, `mfa_methods`, `devices`, `memberships`, `membership_invitations`, `verification_requests`, `policy_acceptances` |
| `portal`: dashboard, appointments, bookings, consultations, orders                                                                                                              | `appointments`, `waitlist_entries`, `bookings`, `consultations`, `telehealth_sessions`, `access_orders`                                               |
| `portal`: health records (allergies, conditions, diagnoses, lab reports, imaging, immunizations, medications, prescriptions, procedures, care plans, timeline, medical history) | Clinical, Diagnostics, MedicationManagement, `medication_statements`, `immunization_recommendations`                                                  |
| `portal`: health tracking, vitals, maternal, preventive, passport, graph                                                                                                        | PersonalHealth: `health_measurements`, `health_goals`, `health_data_sources`, `medication_reminders`, `health_profiles`, `health_passports`           |
| `portal`: family, providers, consent, sharing, privacy                                                                                                                          | `family_members`, `patient_relationships`, `patient_connections`, `consent_grants`, `share_links`, `privacy_preferences`                              |
| `portal`: billing, payments, messages, notifications, support, emergency                                                                                                        | Finance, `message_threads`, `notifications`, `support_tickets`, `response_requests`                                                                   |
| `provider`: practice (profile, credentials, schedule, specialties), appointments, availability, patients, clinical, prescriptions                                               | HealthcareNetwork, CareDelivery, Clinical, MedicationManagement                                                                                       |
| `provider`: diagnostics, pharmacy, supply                                                                                                                                       | Diagnostics, `medication_dispenses`, SupplyChain                                                                                                      |
| `provider`: admissions, wards, beds, nursing, theatre, emergency, critical care, queues, transfers, discharge, blood services                                                   | HealthcareOperations                                                                                                                                  |
| `provider`: care programs, home care, rehabilitation, transitions                                                                                                               | CareDelivery care tables                                                                                                                              |
| `provider`: response (dispatch, fleet, responders, handovers)                                                                                                                   | MedicalResponse                                                                                                                                       |
| `provider`: listings, offerings, promotions, reviews, bookings, orders, fulfilment                                                                                              | HealthcareAccess                                                                                                                                      |
| `provider`: billing, finance, claims, payables, settlements                                                                                                                     | Finance                                                                                                                                               |
| `provider`: integrations, intelligence, governance, quality, safety, reports                                                                                                    | Interoperability, Intelligence, Governance, Analytics                                                                                                 |
| `admin`: users, professionals, organizations, verification                                                                                                                      | Platform, HealthcareNetwork                                                                                                                           |
| `admin`: governance catalogs (specialties, professions, services, tests, medications, packages, countries)                                                                      | `specialties`, `professions`, `organization_types`, `service_catalog`, `test_catalog`, `medication_catalog`, `administrative_areas`                   |
| `admin`: content, finance, integrations, security, support, platform                                                                                                            | ContentManagement, Finance, Interoperability, `audit_events`, `support_tickets`, `feature_flags`, `maintenance_windows`                               |

## Rules that hold everywhere

- **Keys:** `uuid` primary keys made by the application. Every link is a foreign key with no
  cascade.
- **Tenancy:** a tenant-owned row has `workspace_id`, directly or through its parent. Linked rows
  must agree on patient and workspace (composite keys or constraint triggers).
- **Consent:** the only source of access to patient data. `ConsentEvaluationService` checks it.
- **Safe edits:** tables people edit have `version`; a save with an old version is refused.
- **History:** history tables are append only; the database refuses changes and deletes.
- **Money:** whole poisha in `bigint` with a currency; never floating point. Never store card
  numbers.
- **Time:** stored in UTC, shown in Bangladesh time.
- **Secrets and health text:** columns ending `_encrypted` are encrypted by the application;
  `_digest` columns hold a hash only.
- **Status:** every `status` has a fixed list in a database check and a PHP enum.
- **Public data:** only `published` rows appear in discovery.
- **Language:** the product is English-first; a few catalogs carry a Bengali name for search.

## ERDs by domain

Each diagram shows one domain's tables with their primary key, foreign keys and a few key
columns. Tables from other domains appear as plain boxes where a link leaves the domain. Actor
columns (`created_by`, `approved_by` and similar) and the `workspace_id` on almost every table
are left out so the diagrams stay readable. The full columns are in
[DATABASE_SCHEMA.md](DATABASE_SCHEMA.md).

### 1. Platform (32 tables)

Accounts, sign-in, roles, organizations, workspaces, staff membership, verification, audit and platform settings.

Tables: `users`, `account_tokens`, `roles`, `capabilities`, `role_capabilities`, `user_roles`, `organizations`, `workspaces`, `memberships`, `membership_roles`, `verification_requests`, `audit_events`, `access_reviews`, `locations`, `workspace_settings`, `master_data_entries`, `mfa_methods`, `mfa_recovery_codes`, `legacy_user_ids`, `audit_checkpoints`, `break_glass_accesses`, `temporary_access_grants`, `devices`, `idempotency_keys`, `feature_flags`, `maintenance_windows`, `membership_invitations`, `administrative_areas`, `departments`, `policy_acceptances`, `verification_request_documents`, `verification_checks`.

```mermaid
erDiagram
    users |o--o{ account_tokens : "user"
    patients |o--o{ account_tokens : "patient"
    roles ||--o{ role_capabilities : "role"
    capabilities ||--o{ role_capabilities : "capability"
    users ||--o{ user_roles : "user"
    roles ||--o{ user_roles : "role"
    administrative_areas |o--o{ organizations : "area"
    organizations |o--o{ workspaces : "organization"
    workspaces ||--o{ memberships : "workspace"
    users ||--o{ memberships : "user"
    departments |o--o{ memberships : "department"
    memberships ||--o{ membership_roles : "membership"
    roles ||--o{ membership_roles : "role"
    organizations |o--o{ verification_requests : "organization"
    professional_credentials |o--o{ verification_requests : "professional_credential"
    patient_relationships |o--o{ verification_requests : "patient_relationship"
    professionals |o--o{ verification_requests : "professional"
    healthcare_facilities |o--o{ verification_requests : "facility"
    workspaces |o--o{ audit_events : "workspace"
    workspaces ||--o{ access_reviews : "workspace"
    memberships ||--o{ access_reviews : "membership"
    organizations ||--o{ locations : "organization"
    healthcare_facilities |o--o{ locations : "facility"
    administrative_areas |o--o{ locations : "area"
    workspaces ||--o{ workspace_settings : "workspace"
    users ||--o{ mfa_methods : "user"
    users ||--o{ mfa_recovery_codes : "user"
    users ||--o| legacy_user_ids : "user"
    workspaces ||--o{ break_glass_accesses : "workspace"
    users ||--o{ break_glass_accesses : "user"
    workspaces ||--o{ temporary_access_grants : "workspace"
    users ||--o{ temporary_access_grants : "user"
    users ||--o{ devices : "user"
    workspaces |o--o{ feature_flags : "workspace"
    workspaces ||--o{ membership_invitations : "workspace"
    roles |o--o{ membership_invitations : "role"
    administrative_areas |o--o{ administrative_areas : "parent"
    organizations ||--o{ departments : "organization"
    healthcare_facilities |o--o{ departments : "facility"
    specialties |o--o{ departments : "specialty"
    users ||--o{ policy_acceptances : "user"
    verification_requests ||--o{ verification_request_documents : "request"
    documents ||--o{ verification_request_documents : "document"
    verification_requests ||--o{ verification_checks : "request"
    users {
        uuid id PK
        varchar name
        varchar status
    }
    account_tokens {
        uuid id PK
        uuid user_id FK
        uuid patient_id FK
        varchar purpose
    }
    roles {
        uuid id PK
        varchar code
        varchar name
    }
    capabilities {
        uuid id PK
        varchar code
    }
    role_capabilities {
        uuid role_id FK
        uuid capability_id FK
    }
    user_roles {
        uuid user_id FK
        uuid role_id FK
    }
    organizations {
        uuid id PK
        varchar name
        varchar slug
        varchar status
        uuid area_id FK
    }
    workspaces {
        uuid id PK
        uuid organization_id FK
        uuid owner_user_id FK
        varchar name
        varchar status
    }
    memberships {
        uuid id PK
        uuid workspace_id FK
        uuid user_id FK
        varchar status
        uuid department_id FK
    }
    membership_roles {
        uuid membership_id FK
        uuid role_id FK
    }
    verification_requests {
        uuid id PK
        uuid subject_user_id FK
        uuid organization_id FK
        uuid professional_credential_id FK
        uuid requested_by FK
        uuid reviewer_id FK
        varchar status
        uuid patient_relationship_id FK
        uuid professional_id FK
        uuid facility_id FK
    }
    audit_events {
        uuid id PK
        uuid actor_user_id FK
        uuid workspace_id FK
    }
    access_reviews {
        uuid id PK
        uuid workspace_id FK
        uuid membership_id FK
        uuid reviewer_id FK
    }
    locations {
        uuid id PK
        uuid organization_id FK
        uuid facility_id FK
        varchar name
        uuid area_id FK
        varchar status
    }
    workspace_settings {
        uuid id PK
        uuid workspace_id FK
    }
    master_data_entries {
        uuid id PK
        varchar code
        varchar status
    }
    mfa_methods {
        uuid id PK
        uuid user_id FK
    }
    mfa_recovery_codes {
        uuid id PK
        uuid user_id FK
    }
    legacy_user_ids {
        uuid user_id FK
    }
    audit_checkpoints {
        uuid id PK
    }
    break_glass_accesses {
        uuid id PK
        uuid workspace_id FK
        uuid user_id FK
        uuid ended_by FK
    }
    temporary_access_grants {
        uuid id PK
        uuid workspace_id FK
        uuid user_id FK
        uuid granted_by FK
        uuid ended_by FK
    }
    devices {
        uuid id PK
        uuid user_id FK
    }
    idempotency_keys {
        uuid id PK
    }
    feature_flags {
        uuid id PK
        uuid workspace_id FK
        uuid changed_by FK
    }
    maintenance_windows {
        uuid id PK
        varchar title
        timestamptz starts_at
        uuid created_by FK
        varchar status
    }
    membership_invitations {
        uuid id PK
        uuid workspace_id FK
        uuid invited_by FK
        uuid role_id FK
    }
    administrative_areas {
        uuid id PK
        varchar code
        uuid parent_id FK
        varchar status
    }
    departments {
        uuid id PK
        uuid organization_id FK
        varchar name
        varchar code
        varchar status
        uuid facility_id FK
        uuid specialty_id FK
    }
    policy_acceptances {
        uuid id PK
        uuid user_id FK
    }
    verification_request_documents {
        uuid id PK
        uuid request_id FK
        uuid document_id FK
        varchar status
    }
    verification_checks {
        uuid id PK
        uuid request_id FK
        uuid checked_by FK
    }
```

### 2. HealthcareNetwork (25 tables)

Who is who: patients, professionals and their credentials, degrees and specialties; organizations, facilities, opening hours and chambers.

Tables: `patients`, `patient_relationships`, `professionals`, `professional_credentials`, `healthcare_organizations`, `healthcare_facilities`, `specialties`, `professional_specialties`, `professional_affiliations`, `patient_connections`, `professional_scopes`, `professions`, `provider_profiles`, `organization_types`, `patient_identifiers`, `patient_addresses`, `patient_contacts`, `patient_registrations`, `patient_profile_photos`, `professional_qualifications`, `professional_achievements`, `facility_hours`, `facility_amenities`, `facility_media`, `accreditations`.

```mermaid
erDiagram
    users |o--o| patients : "user"
    patients |o--o{ patients : "merged_into_patient"
    patients ||--o{ patient_relationships : "patient"
    users ||--o{ patient_relationships : "delegate_user"
    users ||--o| professionals : "user"
    media_assets |o--o{ professionals : "photo_media"
    professionals ||--o{ professional_credentials : "professional"
    documents |o--o{ professional_credentials : "evidence_document"
    organizations ||--o| healthcare_organizations : "organization"
    healthcare_organizations ||--o{ healthcare_facilities : "healthcare_organization"
    administrative_areas |o--o{ healthcare_facilities : "area"
    specialties |o--o{ specialties : "parent"
    professionals ||--o{ professional_specialties : "professional"
    specialties ||--o{ professional_specialties : "specialty"
    professionals ||--o{ professional_affiliations : "professional"
    healthcare_facilities |o--o{ professional_affiliations : "facility"
    departments |o--o{ professional_affiliations : "department"
    patients ||--o{ patient_connections : "patient"
    professionals |o--o{ patient_connections : "professional"
    professionals ||--o{ professional_scopes : "professional"
    specialties |o--o{ professional_scopes : "specialty"
    documents |o--o{ provider_profiles : "logo_document"
    documents |o--o{ provider_profiles : "cover_document"
    media_assets |o--o{ provider_profiles : "logo_media"
    media_assets |o--o{ provider_profiles : "cover_media"
    patients ||--o{ patient_identifiers : "patient"
    patients ||--o{ patient_addresses : "patient"
    administrative_areas |o--o{ patient_addresses : "area"
    patients ||--o{ patient_contacts : "patient"
    patients ||--o{ patient_registrations : "patient"
    professionals ||--o{ professional_qualifications : "professional"
    documents |o--o{ professional_qualifications : "evidence_document"
    professionals ||--o{ professional_achievements : "professional"
    healthcare_facilities ||--o{ facility_hours : "facility"
    healthcare_facilities ||--o{ facility_amenities : "facility"
    healthcare_facilities ||--o{ facility_media : "facility"
    media_assets ||--o{ facility_media : "media"
    healthcare_organizations |o--o{ accreditations : "healthcare_organization"
    healthcare_facilities |o--o{ accreditations : "facility"
    documents |o--o{ accreditations : "evidence_document"
    patients {
        uuid id PK
        uuid user_id FK
        varchar display_name
        varchar status
        uuid merged_into_patient_id FK
    }
    patient_relationships {
        uuid id PK
        uuid patient_id FK
        uuid delegate_user_id FK
        varchar status
        uuid requested_by FK
        uuid approved_by FK
        uuid ended_by FK
    }
    professionals {
        uuid id PK
        uuid user_id FK
        varchar profession_code
        varchar public_name
        varchar slug
        uuid photo_media_id FK
    }
    professional_credentials {
        uuid id PK
        uuid professional_id FK
        varchar status
        uuid evidence_document_id FK
        uuid verified_by FK
    }
    healthcare_organizations {
        uuid id PK
        uuid organization_id FK
        varchar organization_type
    }
    healthcare_facilities {
        uuid id PK
        uuid healthcare_organization_id FK
        varchar name
        varchar status
        varchar slug
        uuid area_id FK
    }
    specialties {
        uuid id PK
        varchar code
        varchar name
        varchar slug
        varchar status
        uuid parent_id FK
    }
    professional_specialties {
        uuid professional_id FK
        uuid specialty_id FK
    }
    professional_affiliations {
        uuid id PK
        uuid professional_id FK
        uuid workspace_id FK
        uuid facility_id FK
        uuid department_id FK
        varchar status
    }
    patient_connections {
        uuid id PK
        uuid patient_id FK
        uuid professional_id FK
        uuid workspace_id FK
        uuid requested_by FK
        varchar status
    }
    professional_scopes {
        uuid id PK
        uuid professional_id FK
        uuid specialty_id FK
        varchar status
        uuid approved_by FK
    }
    professions {
        uuid id PK
        varchar code
        varchar name
        varchar slug
        varchar status
    }
    provider_profiles {
        uuid id PK
        uuid workspace_id FK
        varchar public_name
        varchar slug
        uuid logo_document_id FK
        uuid cover_document_id FK
        uuid logo_media_id FK
        uuid cover_media_id FK
    }
    organization_types {
        uuid id PK
        varchar code
        varchar name
        varchar slug
        varchar status
    }
    patient_identifiers {
        uuid id PK
        uuid patient_id FK
        varchar status
        uuid recorded_by FK
        uuid verified_by FK
    }
    patient_addresses {
        uuid id PK
        uuid patient_id FK
        uuid area_id FK
    }
    patient_contacts {
        uuid id PK
        uuid patient_id FK
        varchar name
    }
    patient_registrations {
        uuid id PK
        uuid workspace_id FK
        uuid patient_id FK
        varchar status
        uuid registered_by FK
    }
    patient_profile_photos {
        uuid id PK
    }
    professional_qualifications {
        uuid id PK
        uuid professional_id FK
        uuid evidence_document_id FK
    }
    professional_achievements {
        uuid id PK
        uuid professional_id FK
        varchar kind
        varchar title
    }
    facility_hours {
        uuid id PK
        uuid facility_id FK
    }
    facility_amenities {
        uuid facility_id FK
    }
    facility_media {
        uuid id PK
        uuid facility_id FK
        uuid media_id FK
    }
    accreditations {
        uuid id PK
        uuid healthcare_organization_id FK
        uuid facility_id FK
        uuid evidence_document_id FK
    }
```

### 3. PersonalHealth (14 tables)

What the patient keeps for themselves: health profile, family history, home readings, goals, devices, reminders, passport, maternal and preventive plans.

Tables: `health_monitoring_plans`, `preventive_health_plans`, `maternal_health_episodes`, `health_passports`, `health_passport_records`, `health_measurements`, `health_profiles`, `family_health_histories`, `health_goals`, `health_data_sources`, `medication_reminders`, `medication_intake_logs`, `family_members`, `patient_delegates`.

```mermaid
erDiagram
    patients ||--o{ health_monitoring_plans : "patient"
    professionals |o--o{ health_monitoring_plans : "ordered_by"
    patients ||--o{ preventive_health_plans : "patient"
    patient_records |o--o{ preventive_health_plans : "completed_record"
    patients ||--o| maternal_health_episodes : "patient"
    professionals |o--o{ maternal_health_episodes : "lead_professional"
    patients ||--o| health_passports : "patient"
    health_passports ||--o{ health_passport_records : "passport"
    patient_records ||--o{ health_passport_records : "record"
    patients ||--o{ health_measurements : "patient"
    health_monitoring_plans ||--o{ health_measurements : "plan"
    health_data_sources |o--o{ health_measurements : "source"
    patients ||--o| health_profiles : "patient"
    patients ||--o{ family_health_histories : "patient"
    patients ||--o{ health_goals : "patient"
    health_monitoring_plans |o--o{ health_goals : "plan"
    patients ||--o{ health_data_sources : "patient"
    patients ||--o{ medication_reminders : "patient"
    prescription_items |o--o{ medication_reminders : "prescription_item"
    medication_statements |o--o{ medication_reminders : "medication_statement"
    medication_reminders ||--o{ medication_intake_logs : "reminder"
    patients ||--o{ family_members : "patient"
    patients ||--o{ patient_delegates : "patient"
    family_members ||--o{ patient_delegates : "family_member"
    users |o--o{ patient_delegates : "delegate_user"
    health_monitoring_plans {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        varchar metric_code
        varchar unit_code
        varchar status
        uuid ordered_by FK
    }
    preventive_health_plans {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        varchar title
        uuid completed_record_id FK
        varchar status
    }
    maternal_health_episodes {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid lead_professional_id FK
        varchar status
    }
    health_passports {
        uuid id PK
        uuid patient_id FK
    }
    health_passport_records {
        uuid id PK
        uuid passport_id FK
        uuid record_id FK
    }
    health_measurements {
        uuid id PK
        uuid patient_id FK
        uuid plan_id FK
        varchar metric_code
        varchar unit_code
        uuid recorded_by FK
        uuid source_id FK
    }
    health_profiles {
        uuid id PK
        uuid patient_id FK
        varchar blood_group
        uuid updated_by FK
    }
    family_health_histories {
        uuid id PK
        uuid patient_id FK
        uuid recorded_by FK
    }
    health_goals {
        uuid id PK
        uuid patient_id FK
        uuid plan_id FK
        varchar metric_code
        varchar unit_code
        varchar status
        uuid set_by FK
    }
    health_data_sources {
        uuid id PK
        uuid patient_id FK
        varchar status
    }
    medication_reminders {
        uuid id PK
        uuid patient_id FK
        uuid prescription_item_id FK
        uuid medication_statement_id FK
        varchar status
    }
    medication_intake_logs {
        uuid id PK
        uuid reminder_id FK
        varchar status
        uuid recorded_by FK
    }
    family_members {
        uuid id PK
        uuid patient_id FK
        varchar display_name
    }
    patient_delegates {
        uuid id PK
        uuid patient_id FK
        uuid family_member_id FK
        uuid delegate_user_id FK
    }
```

### 4. Clinical (15 tables)

The medical record written by professionals: encounters, notes, diagnoses, conditions, allergies, observations, procedures, immunizations, care plans, referrals, alerts.

Tables: `patient_records`, `encounters`, `clinical_notes`, `diagnoses`, `allergies`, `observations`, `conditions`, `procedures`, `immunizations`, `care_plans`, `referrals`, `clinical_decision_reviews`, `patient_record_amendments`, `immunization_recommendations`, `patient_alerts`.

```mermaid
erDiagram
    patients ||--o{ patient_records : "patient"
    patient_records ||--o| encounters : "record"
    healthcare_facilities |o--o{ encounters : "facility"
    professionals |o--o{ encounters : "professional"
    appointments |o--o| encounters : "appointment"
    departments |o--o{ encounters : "department"
    patient_records ||--o| clinical_notes : "record"
    encounters |o--o{ clinical_notes : "encounter"
    users ||--o{ clinical_notes : "author"
    clinical_notes |o--o{ clinical_notes : "amends"
    patient_records ||--o| diagnoses : "record"
    encounters |o--o{ diagnoses : "encounter"
    patient_records ||--o| allergies : "record"
    patient_records ||--o| observations : "record"
    encounters |o--o{ observations : "encounter"
    patient_records ||--o| conditions : "record"
    patient_records ||--o| procedures : "record"
    encounters |o--o{ procedures : "encounter"
    professionals |o--o{ procedures : "performed_by"
    patient_records ||--o| immunizations : "record"
    encounters |o--o{ immunizations : "encounter"
    professionals |o--o{ immunizations : "administered_by"
    patient_records ||--o| care_plans : "record"
    patient_records ||--o| referrals : "record"
    encounters |o--o{ referrals : "encounter"
    professionals ||--o{ referrals : "referring_professional"
    professionals |o--o{ referrals : "recipient_professional"
    specialties |o--o{ referrals : "specialty"
    appointments |o--o{ referrals : "appointment"
    patient_records ||--o| clinical_decision_reviews : "record"
    ai_requests |o--o{ clinical_decision_reviews : "ai_request"
    patient_records ||--o{ patient_record_amendments : "record"
    patients ||--o{ immunization_recommendations : "patient"
    immunizations |o--o{ immunization_recommendations : "immunization"
    patient_records ||--o| patient_alerts : "record"
    patient_records {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid authored_by FK
        varchar status
    }
    encounters {
        uuid id PK
        uuid record_id FK
        uuid facility_id FK
        uuid professional_id FK
        uuid appointment_id FK
        uuid department_id FK
        varchar status
    }
    clinical_notes {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        uuid author_id FK
        varchar status
        uuid amends_id FK
    }
    diagnoses {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        varchar code
    }
    allergies {
        uuid id PK
        uuid record_id FK
        varchar category
        uuid recorded_by FK
    }
    observations {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        varchar code
        varchar unit_code
    }
    conditions {
        uuid id PK
        uuid record_id FK
        varchar code
        varchar category
        uuid recorded_by FK
    }
    procedures {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        varchar code
        uuid performed_by FK
        varchar status
    }
    immunizations {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        uuid administered_by FK
        varchar status
    }
    care_plans {
        uuid id PK
        uuid record_id FK
        varchar title
        varchar status
    }
    referrals {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        uuid referring_professional_id FK
        uuid recipient_workspace_id FK
        uuid recipient_professional_id FK
        uuid specialty_id FK
        varchar status
        uuid appointment_id FK
    }
    clinical_decision_reviews {
        uuid id PK
        uuid record_id FK
        uuid ai_request_id FK
        varchar status
        uuid reviewer_id FK
    }
    patient_record_amendments {
        uuid id PK
        uuid record_id FK
        uuid amended_by FK
    }
    immunization_recommendations {
        uuid id PK
        uuid patient_id FK
        varchar status
        uuid immunization_id FK
    }
    patient_alerts {
        uuid id PK
        uuid record_id FK
        varchar category
        varchar code
        uuid created_by FK
    }
```

### 5. CareDelivery (27 tables)

Scheduling, fees, appointments, waiting list, consultations and video, intake forms, care programs, home care, follow-ups and transitions.

Tables: `schedules`, `schedule_slots`, `appointments`, `consultations`, `telehealth_sessions`, `care_coordination_cases`, `care_programs`, `care_enrollments`, `care_episodes`, `caregiver_assignments`, `care_visits`, `care_tasks`, `home_care_plans`, `rehabilitation_sessions`, `medication_support_tasks`, `patient_engagement_events`, `follow_ups`, `care_escalations`, `care_transitions`, `schedule_rules`, `schedule_exceptions`, `consultation_fees`, `waitlist_entries`, `questionnaires`, `questionnaire_items`, `questionnaire_responses`, `questionnaire_answers`.

```mermaid
erDiagram
    professionals ||--o{ schedules : "professional"
    healthcare_facilities |o--o{ schedules : "facility"
    departments |o--o{ schedules : "department"
    schedules ||--o{ schedule_slots : "schedule"
    professionals ||--o{ schedule_slots : "professional"
    patients ||--o{ appointments : "patient"
    professionals ||--o{ appointments : "professional"
    schedule_slots |o--o{ appointments : "slot"
    healthcare_facilities |o--o{ appointments : "facility"
    appointments |o--o| appointments : "rescheduled_from"
    consultation_fees |o--o{ appointments : "consultation_fee"
    appointments |o--o| consultations : "appointment"
    encounters ||--o| consultations : "encounter"
    consultations ||--o{ telehealth_sessions : "consultation"
    patients ||--o{ care_coordination_cases : "patient"
    care_episodes |o--o{ care_coordination_cases : "episode"
    care_programs ||--o{ care_enrollments : "program"
    patients ||--o{ care_enrollments : "patient"
    patients ||--o{ care_episodes : "patient"
    care_enrollments |o--o{ care_episodes : "enrollment"
    professionals |o--o{ care_episodes : "lead_professional"
    care_episodes ||--o{ caregiver_assignments : "episode"
    users ||--o{ caregiver_assignments : "caregiver_user"
    patient_relationships |o--o{ caregiver_assignments : "relationship"
    care_episodes ||--o{ care_visits : "episode"
    professionals ||--o{ care_visits : "professional"
    encounters |o--o| care_visits : "encounter"
    patient_addresses |o--o{ care_visits : "address"
    care_episodes ||--o{ care_tasks : "episode"
    care_episodes ||--o| home_care_plans : "episode"
    patient_addresses |o--o{ home_care_plans : "address"
    care_episodes ||--o{ rehabilitation_sessions : "episode"
    professionals ||--o{ rehabilitation_sessions : "professional"
    patient_records |o--o{ rehabilitation_sessions : "note_record"
    care_episodes ||--o{ medication_support_tasks : "episode"
    prescription_items ||--o{ medication_support_tasks : "prescription_item"
    patients ||--o{ patient_engagement_events : "patient"
    patients ||--o{ follow_ups : "patient"
    care_episodes |o--o{ follow_ups : "episode"
    encounters |o--o{ follow_ups : "source_encounter"
    appointments |o--o{ follow_ups : "appointment"
    care_episodes ||--o{ care_escalations : "episode"
    care_episodes ||--o{ care_transitions : "episode"
    documents |o--o{ care_transitions : "handover_document"
    schedules ||--o{ schedule_rules : "schedule"
    schedules ||--o{ schedule_exceptions : "schedule"
    schedules ||--o{ consultation_fees : "schedule"
    patients ||--o{ waitlist_entries : "patient"
    professionals ||--o{ waitlist_entries : "professional"
    schedules |o--o{ waitlist_entries : "schedule"
    schedule_slots |o--o{ waitlist_entries : "offered_slot"
    questionnaires ||--o{ questionnaire_items : "questionnaire"
    questionnaires ||--o{ questionnaire_responses : "questionnaire"
    patients ||--o{ questionnaire_responses : "patient"
    appointments |o--o{ questionnaire_responses : "appointment"
    bookings |o--o{ questionnaire_responses : "booking"
    encounters |o--o{ questionnaire_responses : "encounter"
    questionnaire_responses ||--o{ questionnaire_answers : "response"
    questionnaire_items ||--o{ questionnaire_answers : "item"
    schedules {
        uuid id PK
        uuid workspace_id FK
        uuid professional_id FK
        uuid facility_id FK
        uuid department_id FK
        varchar visit_mode
        varchar status
    }
    schedule_slots {
        uuid id PK
        uuid schedule_id FK
        uuid workspace_id FK
        uuid professional_id FK
        timestamptz starts_at
        varchar status
    }
    appointments {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid professional_id FK
        uuid slot_id FK
        uuid facility_id FK
        uuid booked_by FK
        varchar visit_mode
        varchar visit_type
        timestamptz starts_at
        varchar status
        uuid cancelled_by FK
    }
    consultations {
        uuid id PK
        uuid appointment_id FK
        uuid encounter_id FK
        varchar status
    }
    telehealth_sessions {
        uuid id PK
        uuid consultation_id FK
        varchar status
        timestamptz starts_at
    }
    care_coordination_cases {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid episode_id FK
        uuid coordinator_id FK
        varchar status
    }
    care_programs {
        uuid id PK
        uuid workspace_id FK
        varchar name
        varchar status
    }
    care_enrollments {
        uuid id PK
        uuid program_id FK
        uuid patient_id FK
        varchar status
    }
    care_episodes {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid enrollment_id FK
        uuid lead_professional_id FK
        varchar title
        timestamptz starts_at
        varchar status
    }
    caregiver_assignments {
        uuid id PK
        uuid episode_id FK
        uuid caregiver_user_id FK
        uuid relationship_id FK
        varchar status
    }
    care_visits {
        uuid id PK
        uuid episode_id FK
        uuid professional_id FK
        uuid encounter_id FK
        uuid address_id FK
        varchar status
    }
    care_tasks {
        uuid id PK
        uuid episode_id FK
        uuid assigned_to FK
        varchar title
        uuid completed_by FK
        varchar status
    }
    home_care_plans {
        uuid id PK
        uuid episode_id FK
        uuid address_id FK
        varchar status
    }
    rehabilitation_sessions {
        uuid id PK
        uuid episode_id FK
        uuid professional_id FK
        uuid note_record_id FK
        varchar status
    }
    medication_support_tasks {
        uuid id PK
        uuid episode_id FK
        uuid prescription_item_id FK
        uuid confirmed_by FK
        varchar status
    }
    patient_engagement_events {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        varchar channel
        uuid recorded_by FK
    }
    follow_ups {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid episode_id FK
        uuid source_encounter_id FK
        uuid appointment_id FK
        varchar status
    }
    care_escalations {
        uuid id PK
        uuid episode_id FK
        uuid raised_by FK
        uuid assigned_to FK
        varchar status
    }
    care_transitions {
        uuid id PK
        uuid episode_id FK
        uuid from_workspace_id FK
        uuid to_workspace_id FK
        uuid handover_document_id FK
        uuid requested_by FK
        uuid answered_by FK
        varchar status
    }
    schedule_rules {
        uuid id PK
        uuid schedule_id FK
        time starts_at
    }
    schedule_exceptions {
        uuid id PK
        uuid schedule_id FK
        timestamptz starts_at
        uuid created_by FK
    }
    consultation_fees {
        uuid id PK
        uuid schedule_id FK
        varchar visit_type
        bigint amount_minor
        uuid created_by FK
    }
    waitlist_entries {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid professional_id FK
        uuid schedule_id FK
        varchar visit_mode
        varchar status
        uuid offered_slot_id FK
    }
    questionnaires {
        uuid id PK
        uuid workspace_id FK
        varchar code
        varchar title
        varchar purpose
        varchar status
    }
    questionnaire_items {
        uuid id PK
        uuid questionnaire_id FK
        varchar unit_code
    }
    questionnaire_responses {
        uuid id PK
        uuid questionnaire_id FK
        uuid patient_id FK
        uuid workspace_id FK
        uuid appointment_id FK
        uuid booking_id FK
        uuid encounter_id FK
        uuid submitted_by FK
        varchar status
    }
    questionnaire_answers {
        uuid id PK
        uuid response_id FK
        uuid item_id FK
    }
```

### 6. Diagnostics (14 tables)

Lab and imaging: test catalog and offerings, orders, specimens, work queues, reports, results and acknowledgements.

Tables: `test_catalog`, `diagnostic_orders`, `diagnostic_order_items`, `diagnostic_reports`, `diagnostic_result_items`, `test_offerings`, `laboratory_work_items`, `imaging_studies`, `specimens`, `diagnostic_processing_events`, `diagnostic_quality_reviews`, `result_acknowledgements`, `test_components`, `test_reference_ranges`.

```mermaid
erDiagram
    patient_records ||--o| diagnostic_orders : "record"
    encounters |o--o{ diagnostic_orders : "encounter"
    professionals |o--o{ diagnostic_orders : "requested_by"
    diagnostic_orders ||--o{ diagnostic_order_items : "order"
    test_catalog ||--o{ diagnostic_order_items : "test"
    patient_records ||--o| diagnostic_reports : "record"
    diagnostic_orders |o--o{ diagnostic_reports : "order"
    documents |o--o{ diagnostic_reports : "document"
    diagnostic_reports ||--o{ diagnostic_result_items : "report"
    observations ||--o{ diagnostic_result_items : "observation"
    diagnostic_order_items |o--o{ diagnostic_result_items : "order_item"
    test_catalog ||--o{ test_offerings : "test"
    healthcare_facilities |o--o{ test_offerings : "facility"
    diagnostic_order_items ||--o| laboratory_work_items : "order_item"
    specimens |o--o{ laboratory_work_items : "specimen"
    diagnostic_order_items ||--o{ imaging_studies : "order_item"
    diagnostic_order_items ||--o{ specimens : "order_item"
    diagnostic_order_items ||--o{ diagnostic_processing_events : "order_item"
    diagnostic_reports ||--o{ diagnostic_quality_reviews : "report"
    diagnostic_reports ||--o{ result_acknowledgements : "report"
    observations |o--o{ result_acknowledgements : "observation"
    test_catalog ||--o{ test_components : "test"
    test_components ||--o{ test_reference_ranges : "component"
    test_catalog {
        uuid id PK
        varchar code
        varchar name
        varchar slug
        varchar status
    }
    diagnostic_orders {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        uuid requested_by FK
        varchar order_number
        varchar priority
        varchar status
        uuid performing_workspace_id FK
    }
    diagnostic_order_items {
        uuid id PK
        uuid order_id FK
        uuid test_id FK
    }
    diagnostic_reports {
        uuid id PK
        uuid record_id FK
        varchar title
        uuid order_id FK
        uuid performed_by FK
        uuid verified_by FK
        uuid document_id FK
    }
    diagnostic_result_items {
        uuid id PK
        uuid report_id FK
        uuid observation_id FK
        uuid order_item_id FK
    }
    test_offerings {
        uuid id PK
        uuid test_id FK
        uuid workspace_id FK
        uuid facility_id FK
    }
    laboratory_work_items {
        uuid id PK
        uuid order_item_id FK
        uuid workspace_id FK
        uuid specimen_id FK
        uuid assigned_to FK
        varchar status
    }
    imaging_studies {
        uuid id PK
        uuid order_item_id FK
        varchar status
    }
    specimens {
        uuid id PK
        uuid order_item_id FK
        uuid workspace_id FK
        uuid collected_by FK
        varchar status
    }
    diagnostic_processing_events {
        uuid id PK
        uuid order_item_id FK
        uuid actor_id FK
    }
    diagnostic_quality_reviews {
        uuid id PK
        uuid report_id FK
        uuid reviewer_id FK
    }
    result_acknowledgements {
        uuid id PK
        uuid report_id FK
        uuid observation_id FK
        uuid acknowledged_by FK
    }
    test_components {
        uuid id PK
        uuid test_id FK
        varchar code
        varchar unit_code
    }
    test_reference_ranges {
        uuid id PK
        uuid component_id FK
        uuid workspace_id FK
    }
```

### 7. MedicationManagement (12 tables)

Prescriptions, the medicine catalog, dispensing, administration in hospital, reconciliation, safety reviews, refills and patient-reported medicines.

Tables: `prescriptions`, `prescription_items`, `medication_catalog`, `medication_dispenses`, `medication_administrations`, `medication_reconciliations`, `medication_safety_reviews`, `refill_requests`, `medication_reconciliation_items`, `medication_statements`, `prescription_templates`, `prescription_template_items`.

```mermaid
erDiagram
    patient_records ||--o| prescriptions : "record"
    encounters |o--o{ prescriptions : "encounter"
    professionals ||--o{ prescriptions : "prescriber"
    prescriptions |o--o| prescriptions : "replaces"
    prescriptions ||--o{ prescription_items : "prescription"
    medication_catalog |o--o{ prescription_items : "medication"
    prescription_items |o--o{ medication_dispenses : "prescription_item"
    patients ||--o{ medication_dispenses : "patient"
    medication_catalog ||--o{ medication_dispenses : "medication"
    stock_movements |o--o{ medication_dispenses : "stock_movement"
    product_batches |o--o{ medication_dispenses : "batch"
    prescription_items ||--o{ medication_administrations : "prescription_item"
    inpatient_stays |o--o{ medication_administrations : "stay"
    patient_records ||--o| medication_reconciliations : "record"
    encounters |o--o{ medication_reconciliations : "encounter"
    professionals ||--o{ medication_reconciliations : "reviewer"
    prescriptions ||--o{ medication_safety_reviews : "prescription"
    prescription_items |o--o{ medication_safety_reviews : "prescription_item"
    prescription_items ||--o| refill_requests : "prescription_item"
    medication_reconciliations ||--o{ medication_reconciliation_items : "reconciliation"
    prescription_items |o--o{ medication_reconciliation_items : "prescription_item"
    patients ||--o{ medication_statements : "patient"
    medication_catalog |o--o{ medication_statements : "medication"
    professionals ||--o{ prescription_templates : "professional"
    prescription_templates ||--o{ prescription_template_items : "template"
    medication_catalog |o--o{ prescription_template_items : "medication"
    prescriptions {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        uuid prescriber_id FK
        varchar status
        uuid replaces_id FK
    }
    prescription_items {
        uuid id PK
        uuid prescription_id FK
        uuid medication_id FK
        varchar medication_name
    }
    medication_catalog {
        uuid id PK
        varchar code
        varchar generic_name
        varchar status
    }
    medication_dispenses {
        uuid id PK
        uuid prescription_item_id FK
        uuid patient_id FK
        uuid workspace_id FK
        uuid dispensed_by FK
        uuid medication_id FK
        uuid stock_movement_id FK
        uuid batch_id FK
        varchar status
    }
    medication_administrations {
        uuid id PK
        uuid prescription_item_id FK
        uuid stay_id FK
        uuid administered_by FK
        varchar status
    }
    medication_reconciliations {
        uuid id PK
        uuid record_id FK
        uuid encounter_id FK
        uuid reviewer_id FK
        varchar status
    }
    medication_safety_reviews {
        uuid id PK
        uuid prescription_id FK
        uuid prescription_item_id FK
        varchar status
        uuid reviewer_id FK
    }
    refill_requests {
        uuid id PK
        uuid prescription_item_id FK
        uuid requested_by FK
        uuid pharmacy_workspace_id FK
        varchar status
        uuid answered_by FK
    }
    medication_reconciliation_items {
        uuid id PK
        uuid reconciliation_id FK
        uuid prescription_item_id FK
        varchar medication_name
    }
    medication_statements {
        uuid id PK
        uuid patient_id FK
        uuid medication_id FK
        varchar medication_name
        varchar status
        uuid recorded_by FK
    }
    prescription_templates {
        uuid id PK
        uuid professional_id FK
        varchar name
        varchar status
    }
    prescription_template_items {
        uuid id PK
        uuid template_id FK
        uuid medication_id FK
        varchar medication_name
    }
```

### 8. HealthcareOperations (23 tables)

Running a hospital: outpatient and queues, admissions, wards, beds, nursing, emergency, critical care, theatres, transfers, discharge, blood bank and donors, staff shifts, equipment.

Tables: `institutional_profiles`, `outpatient_visits`, `inpatient_stays`, `admission_requests`, `discharge_summaries`, `patient_transfers`, `queue_tickets`, `wards`, `beds`, `bed_assignments`, `nursing_notes`, `emergency_visits`, `critical_care_stays`, `operating_rooms`, `operation_bookings`, `blood_units`, `workforce_shifts`, `facility_maintenance`, `equipment_assets`, `check_in_points`, `blood_requests`, `blood_crossmatches`, `blood_donors`.

```mermaid
erDiagram
    organizations ||--o| institutional_profiles : "organization"
    encounters ||--o| outpatient_visits : "encounter"
    departments ||--o{ outpatient_visits : "department"
    queue_tickets |o--o{ outpatient_visits : "queue_ticket"
    patients ||--o{ inpatient_stays : "patient"
    healthcare_facilities ||--o{ inpatient_stays : "facility"
    encounters |o--o{ inpatient_stays : "encounter"
    professionals |o--o{ inpatient_stays : "attending_professional"
    patients ||--o{ admission_requests : "patient"
    inpatient_stays |o--o| admission_requests : "stay"
    patient_records ||--o| discharge_summaries : "record"
    inpatient_stays ||--o| discharge_summaries : "stay"
    professionals |o--o{ discharge_summaries : "approved_by"
    inpatient_stays ||--o{ patient_transfers : "stay"
    wards |o--o{ patient_transfers : "from_ward"
    wards ||--o{ patient_transfers : "to_ward"
    beds |o--o{ patient_transfers : "to_bed"
    departments ||--o{ queue_tickets : "department"
    patients ||--o{ queue_tickets : "patient"
    appointments |o--o| queue_tickets : "appointment"
    check_in_points |o--o{ queue_tickets : "check_in_point"
    healthcare_facilities ||--o{ wards : "facility"
    departments |o--o{ wards : "department"
    wards ||--o{ beds : "ward"
    beds ||--o{ bed_assignments : "bed"
    inpatient_stays ||--o{ bed_assignments : "stay"
    patient_records ||--o| nursing_notes : "record"
    inpatient_stays ||--o{ nursing_notes : "stay"
    professionals ||--o{ nursing_notes : "nurse"
    encounters ||--o| emergency_visits : "encounter"
    departments ||--o{ emergency_visits : "department"
    professionals |o--o{ emergency_visits : "triaged_by"
    inpatient_stays ||--o| critical_care_stays : "stay"
    wards ||--o{ critical_care_stays : "ward"
    healthcare_facilities ||--o{ operating_rooms : "facility"
    operating_rooms ||--o{ operation_bookings : "room"
    patients ||--o{ operation_bookings : "patient"
    inpatient_stays |o--o{ operation_bookings : "stay"
    encounters |o--o{ operation_bookings : "encounter"
    professionals ||--o{ operation_bookings : "lead_professional"
    documents |o--o{ operation_bookings : "consent_document"
    memberships ||--o{ workforce_shifts : "membership"
    departments |o--o{ workforce_shifts : "department"
    healthcare_facilities ||--o{ facility_maintenance : "facility"
    equipment_assets |o--o{ facility_maintenance : "equipment"
    healthcare_facilities ||--o{ equipment_assets : "facility"
    departments |o--o{ equipment_assets : "department"
    healthcare_facilities ||--o{ check_in_points : "facility"
    departments |o--o{ check_in_points : "department"
    patients ||--o{ blood_requests : "patient"
    encounters |o--o{ blood_requests : "encounter"
    inpatient_stays |o--o{ blood_requests : "stay"
    professionals ||--o{ blood_requests : "requested_by"
    blood_requests ||--o{ blood_crossmatches : "request"
    blood_units ||--o| blood_crossmatches : "unit"
    users ||--o| blood_donors : "user"
    administrative_areas ||--o{ blood_donors : "area"
    institutional_profiles {
        uuid id PK
        uuid organization_id FK
        varchar status
    }
    outpatient_visits {
        uuid id PK
        uuid encounter_id FK
        uuid department_id FK
        uuid queue_ticket_id FK
        varchar status
    }
    inpatient_stays {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid facility_id FK
        uuid encounter_id FK
        uuid attending_professional_id FK
        varchar status
    }
    admission_requests {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid requested_by FK
        varchar priority
        uuid stay_id FK
        uuid decided_by FK
        varchar status
    }
    discharge_summaries {
        uuid id PK
        uuid record_id FK
        uuid stay_id FK
        uuid approved_by FK
        varchar status
    }
    patient_transfers {
        uuid id PK
        uuid stay_id FK
        uuid from_ward_id FK
        uuid to_ward_id FK
        uuid to_bed_id FK
        uuid requested_by FK
        uuid accepted_by FK
        varchar status
    }
    queue_tickets {
        uuid id PK
        uuid workspace_id FK
        uuid department_id FK
        uuid patient_id FK
        uuid appointment_id FK
        uuid check_in_point_id FK
        varchar priority
        varchar status
    }
    wards {
        uuid id PK
        uuid facility_id FK
        uuid department_id FK
        varchar code
        varchar name
        varchar status
    }
    beds {
        uuid id PK
        uuid ward_id FK
        varchar code
        varchar status
    }
    bed_assignments {
        uuid id PK
        uuid bed_id FK
        uuid stay_id FK
        uuid assigned_by FK
        timestamptz starts_at
    }
    nursing_notes {
        uuid id PK
        uuid record_id FK
        uuid stay_id FK
        uuid nurse_id FK
    }
    emergency_visits {
        uuid id PK
        uuid encounter_id FK
        uuid department_id FK
        uuid triaged_by FK
        varchar status
    }
    critical_care_stays {
        uuid id PK
        uuid stay_id FK
        uuid ward_id FK
        varchar status
    }
    operating_rooms {
        uuid id PK
        uuid facility_id FK
        varchar code
        varchar name
        varchar status
    }
    operation_bookings {
        uuid id PK
        uuid room_id FK
        uuid patient_id FK
        uuid stay_id FK
        uuid encounter_id FK
        uuid lead_professional_id FK
        timestamptz starts_at
        uuid consent_document_id FK
        varchar status
    }
    blood_units {
        uuid id PK
        uuid workspace_id FK
        varchar unit_code
        varchar blood_group
        varchar status
    }
    workforce_shifts {
        uuid id PK
        uuid membership_id FK
        uuid department_id FK
        timestamptz starts_at
        varchar status
    }
    facility_maintenance {
        uuid id PK
        uuid facility_id FK
        uuid equipment_id FK
        varchar title
        varchar priority
        uuid reported_by FK
        uuid assigned_to FK
        varchar status
    }
    equipment_assets {
        uuid id PK
        uuid facility_id FK
        uuid department_id FK
        varchar name
        varchar status
    }
    check_in_points {
        uuid id PK
        uuid workspace_id FK
        uuid facility_id FK
        uuid department_id FK
        varchar name
        varchar status
    }
    blood_requests {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid encounter_id FK
        uuid stay_id FK
        uuid requested_by FK
        varchar blood_group
        varchar status
    }
    blood_crossmatches {
        uuid id PK
        uuid request_id FK
        uuid unit_id FK
        uuid tested_by FK
        uuid issued_by FK
        varchar status
    }
    blood_donors {
        uuid id PK
        uuid user_id FK
        varchar blood_group
        uuid area_id FK
        varchar status
    }
```

### 9. MedicalResponse (13 tables)

Ambulance and emergency response: requests, dispatch, responders, fleet, trips, pre-hospital records and handovers.

Tables: `response_requests`, `dispatch_events`, `active_responses`, `responders`, `response_assignments`, `response_incidents`, `prehospital_records`, `medical_transfers`, `fleet_vehicles`, `medical_transport_trips`, `medical_handovers`, `coverage_areas`, `readiness_checks`.

```mermaid
erDiagram
    patients |o--o{ response_requests : "patient"
    administrative_areas |o--o{ response_requests : "area"
    response_requests ||--o{ dispatch_events : "request"
    active_responses |o--o{ dispatch_events : "response"
    response_requests ||--o| active_responses : "request"
    memberships ||--o| responders : "membership"
    professionals |o--o{ responders : "professional"
    active_responses ||--o{ response_assignments : "response"
    responders ||--o| response_assignments : "responder"
    fleet_vehicles |o--o{ response_assignments : "vehicle"
    active_responses ||--o{ response_incidents : "response"
    incidents |o--o{ response_incidents : "incident"
    patient_records ||--o| prehospital_records : "record"
    active_responses ||--o{ prehospital_records : "response"
    users ||--o{ prehospital_records : "author"
    active_responses |o--o{ medical_transfers : "response"
    patients ||--o{ medical_transfers : "patient"
    healthcare_facilities |o--o{ medical_transfers : "origin_facility"
    healthcare_facilities ||--o{ medical_transfers : "destination_facility"
    inpatient_stays |o--o{ medical_transfers : "stay"
    medical_transfers |o--o{ medical_transport_trips : "transfer"
    active_responses |o--o{ medical_transport_trips : "response"
    fleet_vehicles ||--o| medical_transport_trips : "vehicle"
    medical_transfers |o--o{ medical_handovers : "transfer"
    active_responses |o--o{ medical_handovers : "response"
    patient_records |o--o{ medical_handovers : "summary_record"
    documents |o--o{ medical_handovers : "document"
    administrative_areas ||--o{ coverage_areas : "area"
    fleet_vehicles |o--o{ readiness_checks : "vehicle"
    response_requests {
        uuid id PK
        uuid patient_id FK
        uuid requester_id FK
        uuid area_id FK
        varchar status
    }
    dispatch_events {
        uuid id PK
        uuid request_id FK
        uuid response_id FK
        uuid dispatcher_id FK
    }
    active_responses {
        uuid id PK
        uuid request_id FK
        uuid workspace_id FK
        uuid accepted_by FK
        varchar status
    }
    responders {
        uuid id PK
        uuid membership_id FK
        uuid professional_id FK
        varchar status
    }
    response_assignments {
        uuid id PK
        uuid response_id FK
        uuid responder_id FK
        uuid vehicle_id FK
        uuid assigned_by FK
        varchar status
    }
    response_incidents {
        uuid id PK
        uuid response_id FK
        uuid incident_id FK
        uuid reported_by FK
        varchar status
    }
    prehospital_records {
        uuid id PK
        uuid record_id FK
        uuid response_id FK
        uuid author_id FK
    }
    medical_transfers {
        uuid id PK
        uuid response_id FK
        uuid patient_id FK
        uuid requested_by FK
        uuid origin_facility_id FK
        uuid destination_facility_id FK
        uuid stay_id FK
        uuid accepted_by FK
        varchar status
    }
    fleet_vehicles {
        uuid id PK
        uuid workspace_id FK
        varchar status
    }
    medical_transport_trips {
        uuid id PK
        uuid transfer_id FK
        uuid response_id FK
        uuid vehicle_id FK
        varchar status
    }
    medical_handovers {
        uuid id PK
        uuid transfer_id FK
        uuid response_id FK
        uuid handed_by FK
        uuid receiving_user_id FK
        uuid summary_record_id FK
        uuid document_id FK
        varchar status
    }
    coverage_areas {
        uuid id PK
        uuid workspace_id FK
        uuid area_id FK
        varchar status
    }
    readiness_checks {
        uuid id PK
        uuid workspace_id FK
        uuid vehicle_id FK
        uuid checked_by FK
    }
```

### 10. HealthcareAccess (19 tables)

The marketplace: services, packages, listings, availability, bookings, orders with prescriptions and delivery, promotions, reviews and saved providers.

Tables: `service_catalog`, `service_offerings`, `healthcare_packages`, `package_items`, `listings`, `offering_availability`, `bookings`, `reservations`, `access_orders`, `access_order_items`, `fulfillment_events`, `promotions`, `reviews`, `review_reports`, `saved_providers`, `review_aspects`, `promotion_redemptions`, `order_prescriptions`, `rating_summaries`.

```mermaid
erDiagram
    service_catalog ||--o{ service_offerings : "service"
    healthcare_facilities |o--o{ service_offerings : "facility"
    professionals |o--o{ service_offerings : "professional"
    media_assets |o--o{ healthcare_packages : "cover_media"
    healthcare_packages ||--o{ package_items : "package"
    service_catalog |o--o{ package_items : "service"
    test_catalog |o--o{ package_items : "test"
    service_offerings |o--o{ listings : "service_offering"
    test_offerings |o--o{ listings : "test_offering"
    healthcare_packages |o--o{ listings : "package"
    service_offerings ||--o{ offering_availability : "service_offering"
    patients ||--o{ bookings : "patient"
    service_offerings ||--o{ bookings : "service_offering"
    offering_availability |o--o{ bookings : "availability"
    access_order_items |o--o| bookings : "order_item"
    appointments |o--o| bookings : "appointment"
    offering_availability ||--o{ reservations : "availability"
    bookings |o--o| reservations : "booking"
    patients ||--o{ access_orders : "patient"
    patient_addresses |o--o{ access_orders : "delivery_address"
    access_orders ||--o{ access_order_items : "order"
    service_offerings |o--o{ access_order_items : "service_offering"
    test_offerings |o--o{ access_order_items : "test_offering"
    healthcare_packages |o--o{ access_order_items : "package"
    products |o--o{ access_order_items : "product"
    access_order_items ||--o{ fulfillment_events : "order_item"
    appointments |o--o{ reviews : "appointment"
    bookings |o--o{ reviews : "booking"
    users ||--o{ reviews : "author"
    professionals |o--o{ reviews : "professional"
    healthcare_facilities |o--o{ reviews : "facility"
    service_offerings |o--o{ reviews : "service_offering"
    reviews ||--o{ review_reports : "review"
    users ||--o{ saved_providers : "user"
    professionals |o--o{ saved_providers : "professional"
    healthcare_facilities |o--o{ saved_providers : "facility"
    service_offerings |o--o{ saved_providers : "service_offering"
    reviews ||--o{ review_aspects : "review"
    promotions ||--o{ promotion_redemptions : "promotion"
    users ||--o{ promotion_redemptions : "user"
    access_orders |o--o{ promotion_redemptions : "order"
    bookings |o--o{ promotion_redemptions : "booking"
    access_orders ||--o{ order_prescriptions : "order"
    prescriptions |o--o{ order_prescriptions : "prescription"
    documents |o--o{ order_prescriptions : "document"
    professionals |o--o{ rating_summaries : "professional"
    healthcare_facilities |o--o{ rating_summaries : "facility"
    service_offerings |o--o{ rating_summaries : "service_offering"
    service_catalog {
        uuid id PK
        varchar code
        varchar name
        varchar slug
        varchar status
    }
    service_offerings {
        uuid id PK
        uuid service_id FK
        uuid workspace_id FK
        uuid facility_id FK
        uuid professional_id FK
    }
    healthcare_packages {
        uuid id PK
        uuid workspace_id FK
        varchar name
        varchar slug
        bigint price_minor
        uuid cover_media_id FK
    }
    package_items {
        uuid id PK
        uuid package_id FK
        uuid service_id FK
        uuid test_id FK
    }
    listings {
        uuid id PK
        uuid workspace_id FK
        uuid service_offering_id FK
        uuid test_offering_id FK
        uuid package_id FK
        varchar title
        varchar slug
    }
    offering_availability {
        uuid id PK
        uuid service_offering_id FK
        timestamptz starts_at
        varchar status
    }
    bookings {
        uuid id PK
        uuid patient_id FK
        uuid service_offering_id FK
        uuid availability_id FK
        uuid order_item_id FK
        uuid appointment_id FK
        uuid booked_by FK
        varchar status
    }
    reservations {
        uuid id PK
        uuid availability_id FK
        uuid booking_id FK
        uuid held_by FK
        varchar status
    }
    access_orders {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        varchar order_number
        uuid ordered_by FK
        varchar status
        uuid delivery_address_id FK
    }
    access_order_items {
        uuid id PK
        uuid order_id FK
        uuid service_offering_id FK
        uuid test_offering_id FK
        uuid package_id FK
        uuid product_id FK
    }
    fulfillment_events {
        uuid id PK
        uuid order_item_id FK
        uuid actor_id FK
    }
    promotions {
        uuid id PK
        uuid workspace_id FK
        varchar code
        varchar title
        bigint amount_minor
        timestamptz starts_at
    }
    reviews {
        uuid id PK
        uuid appointment_id FK
        uuid booking_id FK
        uuid author_id FK
        smallint rating
        uuid moderated_by FK
        uuid professional_id FK
        uuid facility_id FK
        uuid service_offering_id FK
    }
    review_reports {
        uuid id PK
        uuid review_id FK
        uuid reported_by FK
        varchar status
        uuid decided_by FK
    }
    saved_providers {
        uuid id PK
        uuid user_id FK
        uuid professional_id FK
        uuid facility_id FK
        uuid service_offering_id FK
    }
    review_aspects {
        uuid review_id FK
        smallint rating
    }
    promotion_redemptions {
        uuid id PK
        uuid promotion_id FK
        uuid user_id FK
        uuid order_id FK
        uuid booking_id FK
    }
    order_prescriptions {
        uuid id PK
        uuid order_id FK
        uuid prescription_id FK
        uuid document_id FK
        varchar status
        uuid checked_by FK
    }
    rating_summaries {
        uuid id PK
        uuid professional_id FK
        uuid facility_id FK
        uuid service_offering_id FK
    }
```

### 11. Finance (35 tables)

Prices, estimates, charges, invoices, payments, refunds, insurance and claims, subscriptions, wallet credit, referrals, payouts and accounting.

Tables: `service_prices`, `estimates`, `estimate_items`, `charges`, `billing_accounts`, `invoices`, `invoice_items`, `payments`, `refunds`, `insurers`, `insurance_coverages`, `claims`, `claim_items`, `reimbursements`, `payables`, `compensation_entries`, `commissions`, `settlements`, `ledger_accounts`, `journal_entries`, `journal_lines`, `financial_reconciliations`, `financial_report_runs`, `tax_rates`, `payment_provider_events`, `settlement_items`, `provider_insurance_acceptances`, `subscription_plans`, `subscriptions`, `subscription_members`, `wallet_accounts`, `wallet_entries`, `referral_codes`, `referral_redemptions`, `payment_methods`.

```mermaid
erDiagram
    service_offerings |o--o{ service_prices : "service_offering"
    test_offerings |o--o{ service_prices : "test_offering"
    healthcare_packages |o--o{ service_prices : "package"
    products |o--o{ service_prices : "product"
    patients ||--o{ estimates : "patient"
    estimates ||--o{ estimate_items : "estimate"
    patients ||--o{ charges : "patient"
    billing_accounts ||--o{ charges : "billing_account"
    encounters |o--o{ charges : "encounter"
    inpatient_stays |o--o{ charges : "stay"
    access_order_items |o--o| charges : "order_item"
    diagnostic_order_items |o--o| charges : "diagnostic_order_item"
    medication_dispenses |o--o| charges : "dispense"
    patients ||--o{ billing_accounts : "patient"
    billing_accounts ||--o{ invoices : "billing_account"
    access_orders |o--o{ invoices : "order"
    invoices |o--o{ invoices : "corrects_invoice"
    invoices ||--o{ invoice_items : "invoice"
    charges |o--o| invoice_items : "charge"
    tax_rates |o--o{ invoice_items : "tax_rate"
    invoices ||--o{ payments : "invoice"
    payments ||--o{ refunds : "payment"
    organizations ||--o| insurers : "organization"
    patients ||--o{ insurance_coverages : "patient"
    insurers ||--o{ insurance_coverages : "insurer"
    insurance_coverages ||--o{ claims : "coverage"
    invoices ||--o{ claims : "invoice"
    claims ||--o{ claim_items : "claim"
    invoice_items ||--o{ claim_items : "invoice_item"
    claims ||--o{ reimbursements : "claim"
    payments |o--o{ reimbursements : "payment"
    organizations ||--o{ payables : "counterparty"
    purchase_orders |o--o{ payables : "purchase_order"
    memberships ||--o{ compensation_entries : "membership"
    payments ||--o{ commissions : "payment"
    organizations ||--o{ commissions : "beneficiary"
    ledger_accounts |o--o{ ledger_accounts : "parent"
    journal_entries |o--o| journal_entries : "reverses"
    journal_entries ||--o{ journal_lines : "journal"
    ledger_accounts ||--o{ journal_lines : "account"
    settlements |o--o{ financial_reconciliations : "settlement"
    documents |o--o{ financial_report_runs : "document"
    payments |o--o{ payment_provider_events : "payment"
    settlements ||--o{ settlement_items : "settlement"
    payments |o--o| settlement_items : "payment"
    refunds |o--o| settlement_items : "refund"
    insurers ||--o{ provider_insurance_acceptances : "insurer"
    healthcare_facilities |o--o{ provider_insurance_acceptances : "facility"
    subscription_plans ||--o{ subscriptions : "plan"
    users ||--o{ subscriptions : "payer_user"
    billing_accounts |o--o{ subscriptions : "billing_account"
    subscriptions ||--o{ subscription_members : "subscription"
    patients ||--o{ subscription_members : "patient"
    users ||--o{ wallet_accounts : "user"
    wallet_accounts ||--o{ wallet_entries : "wallet"
    refunds |o--o{ wallet_entries : "refund"
    payments |o--o{ wallet_entries : "payment"
    users ||--o| referral_codes : "user"
    referral_codes ||--o{ referral_redemptions : "referral_code"
    users ||--o| referral_redemptions : "referred_user"
    wallet_entries |o--o{ referral_redemptions : "reward_entry"
    users ||--o| payment_methods : "user"
    service_prices {
        uuid id PK
        uuid service_offering_id FK
        uuid test_offering_id FK
        uuid package_id FK
        bigint amount_minor
        uuid created_by FK
        uuid product_id FK
    }
    estimates {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        varchar status
        uuid created_by FK
    }
    estimate_items {
        uuid id PK
        uuid estimate_id FK
    }
    charges {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid billing_account_id FK
        uuid encounter_id FK
        uuid stay_id FK
        uuid order_item_id FK
        uuid diagnostic_order_item_id FK
        uuid dispense_id FK
        bigint amount_minor
        uuid created_by FK
        varchar status
    }
    billing_accounts {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        varchar status
    }
    invoices {
        uuid id PK
        uuid billing_account_id FK
        uuid order_id FK
        varchar invoice_number
        uuid corrects_invoice_id FK
        varchar status
    }
    invoice_items {
        uuid id PK
        uuid invoice_id FK
        uuid charge_id FK
        uuid tax_rate_id FK
    }
    payments {
        uuid id PK
        uuid invoice_id FK
        bigint amount_minor
        uuid received_by FK
        varchar status
    }
    refunds {
        uuid id PK
        uuid payment_id FK
        bigint amount_minor
        uuid requested_by FK
        uuid approved_by FK
        varchar status
    }
    insurers {
        uuid id PK
        uuid organization_id FK
        varchar status
    }
    insurance_coverages {
        uuid id PK
        uuid patient_id FK
        uuid insurer_id FK
        varchar status
    }
    claims {
        uuid id PK
        uuid coverage_id FK
        uuid invoice_id FK
        uuid decided_by FK
        varchar status
    }
    claim_items {
        uuid id PK
        uuid claim_id FK
        uuid invoice_item_id FK
    }
    reimbursements {
        uuid id PK
        uuid claim_id FK
        uuid payment_id FK
        bigint amount_minor
        varchar status
    }
    payables {
        uuid id PK
        uuid workspace_id FK
        uuid counterparty_id FK
        uuid purchase_order_id FK
        bigint amount_minor
        uuid approved_by FK
        varchar status
    }
    compensation_entries {
        uuid id PK
        uuid membership_id FK
        bigint amount_minor
        uuid approved_by FK
        varchar status
    }
    commissions {
        uuid id PK
        uuid payment_id FK
        uuid beneficiary_id FK
        bigint amount_minor
        varchar status
    }
    settlements {
        uuid id PK
        uuid workspace_id FK
        varchar status
    }
    ledger_accounts {
        uuid id PK
        uuid workspace_id FK
        varchar code
        varchar name
        uuid parent_id FK
        varchar status
    }
    journal_entries {
        uuid id PK
        uuid workspace_id FK
        uuid posted_by FK
        uuid reverses_id FK
        varchar status
    }
    journal_lines {
        uuid id PK
        uuid journal_id FK
        uuid account_id FK
        uuid workspace_id FK
    }
    financial_reconciliations {
        uuid id PK
        uuid workspace_id FK
        uuid settlement_id FK
        uuid prepared_by FK
        uuid reviewed_by FK
        varchar status
    }
    financial_report_runs {
        uuid id PK
        uuid workspace_id FK
        uuid requested_by FK
        uuid document_id FK
        varchar status
    }
    tax_rates {
        uuid id PK
        varchar code
        varchar name
        varchar status
    }
    payment_provider_events {
        uuid id PK
        uuid payment_id FK
    }
    settlement_items {
        uuid id PK
        uuid settlement_id FK
        uuid payment_id FK
        uuid refund_id FK
    }
    provider_insurance_acceptances {
        uuid id PK
        uuid insurer_id FK
        uuid workspace_id FK
        uuid facility_id FK
        varchar status
    }
    subscription_plans {
        uuid id PK
        uuid workspace_id FK
        varchar code
        varchar name
        bigint price_minor
        varchar status
    }
    subscriptions {
        uuid id PK
        uuid plan_id FK
        uuid payer_user_id FK
        uuid billing_account_id FK
        varchar status
    }
    subscription_members {
        uuid id PK
        uuid subscription_id FK
        uuid patient_id FK
    }
    wallet_accounts {
        uuid id PK
        uuid user_id FK
        varchar status
    }
    wallet_entries {
        uuid id PK
        uuid wallet_id FK
        bigint amount_minor
        uuid refund_id FK
        uuid payment_id FK
        uuid created_by FK
    }
    referral_codes {
        uuid id PK
        uuid user_id FK
        varchar code
        varchar status
    }
    referral_redemptions {
        uuid id PK
        uuid referral_code_id FK
        uuid referred_user_id FK
        uuid reward_entry_id FK
    }
    payment_methods {
        uuid id PK
        uuid user_id FK
        varchar status
    }
```

### 12. SupplyChain (21 tables)

Stock for pharmacies and hospitals: products, batches, warehouses, movements, purchasing, receiving, transfers, returns and recalls.

Tables: `products`, `warehouses`, `product_batches`, `stock_movements`, `suppliers`, `procurement_cases`, `requisitions`, `requisition_items`, `purchase_orders`, `purchase_order_items`, `receipts`, `receipt_items`, `stock_transfers`, `stock_transfer_items`, `distribution_orders`, `distribution_items`, `stock_returns`, `product_recalls`, `stock_balances`, `stock_counts`, `stock_count_items`.

```mermaid
erDiagram
    medication_catalog |o--o{ products : "medication"
    healthcare_facilities |o--o{ warehouses : "facility"
    products ||--o{ product_batches : "product"
    warehouses ||--o{ stock_movements : "warehouse"
    product_batches ||--o{ stock_movements : "batch"
    organizations |o--o{ suppliers : "organization"
    procurement_cases |o--o{ requisitions : "case"
    warehouses ||--o{ requisitions : "warehouse"
    requisitions ||--o{ requisition_items : "requisition"
    products ||--o{ requisition_items : "product"
    procurement_cases |o--o{ purchase_orders : "case"
    requisitions |o--o{ purchase_orders : "requisition"
    suppliers ||--o{ purchase_orders : "supplier"
    purchase_orders ||--o{ purchase_order_items : "purchase_order"
    products ||--o{ purchase_order_items : "product"
    purchase_orders ||--o{ receipts : "purchase_order"
    warehouses ||--o{ receipts : "warehouse"
    receipts ||--o{ receipt_items : "receipt"
    purchase_order_items ||--o{ receipt_items : "purchase_order_item"
    product_batches ||--o{ receipt_items : "batch"
    stock_movements |o--o{ receipt_items : "movement"
    warehouses ||--o{ stock_transfers : "from_warehouse"
    warehouses ||--o{ stock_transfers : "to_warehouse"
    stock_transfers ||--o{ stock_transfer_items : "transfer"
    product_batches ||--o{ stock_transfer_items : "batch"
    warehouses ||--o{ distribution_orders : "warehouse"
    organizations ||--o{ distribution_orders : "recipient"
    distribution_orders ||--o{ distribution_items : "distribution"
    product_batches ||--o{ distribution_items : "batch"
    warehouses ||--o{ stock_returns : "warehouse"
    product_batches ||--o{ stock_returns : "batch"
    suppliers |o--o{ stock_returns : "supplier"
    medication_dispenses |o--o{ stock_returns : "dispense"
    stock_movements |o--o{ stock_returns : "movement"
    product_batches ||--o| product_recalls : "batch"
    warehouses ||--o{ stock_balances : "warehouse"
    product_batches ||--o{ stock_balances : "batch"
    warehouses ||--o| stock_counts : "warehouse"
    stock_counts ||--o{ stock_count_items : "count"
    product_batches ||--o{ stock_count_items : "batch"
    stock_movements |o--o{ stock_count_items : "movement"
    products {
        uuid id PK
        uuid workspace_id FK
        uuid medication_id FK
        varchar code
        varchar name
        varchar category
        varchar status
    }
    warehouses {
        uuid id PK
        uuid workspace_id FK
        uuid facility_id FK
        varchar code
        varchar name
        varchar status
    }
    product_batches {
        uuid id PK
        uuid product_id FK
        varchar status
    }
    stock_movements {
        uuid id PK
        uuid warehouse_id FK
        uuid batch_id FK
        uuid moved_by FK
    }
    suppliers {
        uuid id PK
        uuid workspace_id FK
        uuid organization_id FK
        varchar name
        varchar status
    }
    procurement_cases {
        uuid id PK
        uuid workspace_id FK
        varchar title
        uuid requested_by FK
        varchar status
    }
    requisitions {
        uuid id PK
        uuid case_id FK
        uuid workspace_id FK
        uuid warehouse_id FK
        uuid requested_by FK
        uuid approved_by FK
        varchar status
    }
    requisition_items {
        uuid id PK
        uuid requisition_id FK
        uuid product_id FK
    }
    purchase_orders {
        uuid id PK
        uuid workspace_id FK
        uuid case_id FK
        uuid requisition_id FK
        uuid supplier_id FK
        varchar order_number
        uuid ordered_by FK
        uuid approved_by FK
        varchar status
    }
    purchase_order_items {
        uuid id PK
        uuid purchase_order_id FK
        uuid product_id FK
    }
    receipts {
        uuid id PK
        uuid purchase_order_id FK
        uuid warehouse_id FK
        uuid received_by FK
        varchar status
    }
    receipt_items {
        uuid id PK
        uuid receipt_id FK
        uuid purchase_order_item_id FK
        uuid batch_id FK
        uuid movement_id FK
    }
    stock_transfers {
        uuid id PK
        uuid from_warehouse_id FK
        uuid to_warehouse_id FK
        uuid requested_by FK
        uuid received_by FK
        varchar status
    }
    stock_transfer_items {
        uuid id PK
        uuid transfer_id FK
        uuid batch_id FK
    }
    distribution_orders {
        uuid id PK
        uuid warehouse_id FK
        uuid recipient_id FK
        varchar order_number
        uuid requested_by FK
        varchar status
    }
    distribution_items {
        uuid id PK
        uuid distribution_id FK
        uuid batch_id FK
    }
    stock_returns {
        uuid id PK
        uuid warehouse_id FK
        uuid batch_id FK
        uuid supplier_id FK
        uuid dispense_id FK
        uuid recorded_by FK
        uuid movement_id FK
        varchar status
    }
    product_recalls {
        uuid id PK
        uuid batch_id FK
        uuid initiated_by FK
        varchar status
    }
    stock_balances {
        uuid id PK
        uuid warehouse_id FK
        uuid batch_id FK
    }
    stock_counts {
        uuid id PK
        uuid warehouse_id FK
        uuid counted_by FK
        uuid approved_by FK
        varchar status
    }
    stock_count_items {
        uuid id PK
        uuid count_id FK
        uuid batch_id FK
        uuid movement_id FK
    }
```

### 13. Interoperability (11 tables)

Links to outside systems: connections, patient matching, exchanges, source records, sync runs and reconciliation.

Tables: `external_systems`, `system_connections`, `external_patient_mappings`, `exchange_transactions`, `source_records`, `transformation_outcomes`, `sync_runs`, `integration_ingress_events`, `external_organizations`, `patient_match_reviews`, `exchange_reconciliations`.

```mermaid
erDiagram
    external_systems ||--o| system_connections : "external_system"
    external_systems ||--o{ external_patient_mappings : "external_system"
    patients ||--o{ external_patient_mappings : "patient"
    system_connections ||--o{ exchange_transactions : "connection"
    external_systems ||--o{ source_records : "external_system"
    exchange_transactions ||--o{ source_records : "exchange"
    patient_records ||--o| source_records : "record"
    exchange_transactions ||--o{ transformation_outcomes : "exchange"
    patient_records |o--o{ transformation_outcomes : "record"
    system_connections ||--o{ sync_runs : "connection"
    system_connections |o--o{ integration_ingress_events : "connection"
    external_systems ||--o{ external_organizations : "external_system"
    organizations |o--o{ external_organizations : "organization"
    healthcare_facilities |o--o{ external_organizations : "facility"
    external_systems |o--o{ patient_match_reviews : "external_system"
    patients |o--o{ patient_match_reviews : "first_patient"
    patients |o--o{ patient_match_reviews : "candidate_patient"
    exchange_transactions ||--o{ exchange_reconciliations : "exchange"
    external_systems {
        uuid id PK
        uuid workspace_id FK
        varchar name
        varchar status
    }
    system_connections {
        uuid id PK
        uuid external_system_id FK
        uuid workspace_id FK
        varchar status
    }
    external_patient_mappings {
        uuid id PK
        uuid external_system_id FK
        uuid patient_id FK
        varchar status
    }
    exchange_transactions {
        uuid id PK
        uuid connection_id FK
        varchar status
    }
    source_records {
        uuid id PK
        uuid external_system_id FK
        uuid exchange_id FK
        uuid record_id FK
    }
    transformation_outcomes {
        uuid id PK
        uuid exchange_id FK
        varchar status
        uuid record_id FK
    }
    sync_runs {
        uuid id PK
        uuid connection_id FK
        varchar status
    }
    integration_ingress_events {
        uuid id PK
        uuid connection_id FK
    }
    external_organizations {
        uuid id PK
        uuid external_system_id FK
        uuid organization_id FK
        uuid facility_id FK
        varchar status
    }
    patient_match_reviews {
        uuid id PK
        uuid external_system_id FK
        uuid first_patient_id FK
        uuid candidate_patient_id FK
        uuid reviewer_id FK
        varchar status
    }
    exchange_reconciliations {
        uuid id PK
        uuid exchange_id FK
        uuid reviewer_id FK
        varchar status
    }
```

### 14. Intelligence (13 tables)

AI assistance under human review: requests, sources, outputs, conversations, tasks, workflows, knowledge, settings, usage and feedback.

Tables: `ai_requests`, `ai_request_sources`, `ai_outputs`, `ai_conversations`, `ai_messages`, `ai_tasks`, `ai_workflows`, `knowledge_sources`, `ai_settings`, `ai_usage_events`, `ai_feedback`, `ai_reviews`, `ai_workflow_definitions`.

```mermaid
erDiagram
    patients |o--o{ ai_requests : "patient"
    ai_conversations |o--o{ ai_requests : "conversation"
    consent_grants |o--o{ ai_requests : "consent"
    ai_requests ||--o{ ai_request_sources : "ai_request"
    patient_records ||--o{ ai_request_sources : "record"
    ai_requests ||--o| ai_outputs : "ai_request"
    documents |o--o{ ai_outputs : "output_document"
    patients |o--o{ ai_conversations : "patient"
    ai_conversations ||--o{ ai_messages : "conversation"
    ai_requests |o--o{ ai_messages : "ai_request"
    ai_requests ||--o{ ai_tasks : "ai_request"
    documents ||--o{ knowledge_sources : "document"
    ai_governance_reviews |o--o{ ai_settings : "approved_review"
    ai_requests ||--o{ ai_usage_events : "ai_request"
    ai_outputs ||--o{ ai_feedback : "output"
    users ||--o{ ai_feedback : "user"
    ai_outputs ||--o{ ai_reviews : "output"
    ai_requests {
        uuid id PK
        uuid requester_id FK
        uuid patient_id FK
        uuid workspace_id FK
        uuid conversation_id FK
        uuid consent_id FK
        varchar status
    }
    ai_request_sources {
        uuid id PK
        uuid ai_request_id FK
        uuid record_id FK
    }
    ai_outputs {
        uuid id PK
        uuid ai_request_id FK
        uuid output_document_id FK
    }
    ai_conversations {
        uuid id PK
        uuid owner_id FK
        uuid patient_id FK
        uuid workspace_id FK
        varchar title
        varchar status
    }
    ai_messages {
        uuid id PK
        uuid conversation_id FK
        uuid ai_request_id FK
    }
    ai_tasks {
        uuid id PK
        uuid ai_request_id FK
        uuid assigned_to FK
        varchar title
        varchar status
        uuid decided_by FK
    }
    ai_workflows {
        uuid id PK
        uuid workspace_id FK
        varchar workflow_key
        uuid approved_by FK
        varchar status
    }
    knowledge_sources {
        uuid id PK
        uuid workspace_id FK
        uuid document_id FK
        varchar title
        uuid reviewed_by FK
        varchar status
    }
    ai_settings {
        uuid id PK
        uuid workspace_id FK
        uuid approved_review_id FK
    }
    ai_usage_events {
        uuid id PK
        uuid ai_request_id FK
    }
    ai_feedback {
        uuid id PK
        uuid output_id FK
        uuid user_id FK
    }
    ai_reviews {
        uuid id PK
        uuid output_id FK
        uuid reviewer_id FK
    }
    ai_workflow_definitions {
        uuid id PK
        uuid workspace_id FK
        varchar workflow_key
        uuid approved_by FK
        varchar status
    }
```

### 15. Privacy (11 tables)

Consent, sharing links, privacy choices, data requests, retention rules and legal holds.

Tables: `consent_grants`, `consent_scopes`, `consent_events`, `share_links`, `share_link_records`, `privacy_preferences`, `data_subject_requests`, `retention_rules`, `legal_holds`, `consent_versions`, `consent_directives`.

```mermaid
erDiagram
    patients ||--o{ consent_grants : "patient"
    users |o--o{ consent_grants : "grantor_user"
    users |o--o{ consent_grants : "recipient_user"
    consent_versions |o--o{ consent_grants : "consent_version"
    patient_relationships |o--o{ consent_grants : "relationship"
    consent_grants ||--o{ consent_scopes : "consent"
    patient_records |o--o{ consent_scopes : "record"
    consent_grants ||--o{ consent_events : "consent"
    consent_grants ||--o{ share_links : "consent"
    share_links ||--o{ share_link_records : "share_link"
    patient_records ||--o{ share_link_records : "record"
    users ||--o{ privacy_preferences : "user"
    users ||--o{ data_subject_requests : "user"
    patients |o--o{ data_subject_requests : "patient"
    patients |o--o{ legal_holds : "patient"
    patient_records |o--o{ legal_holds : "record"
    patients ||--o{ consent_directives : "patient"
    patient_records |o--o| consent_directives : "record"
    consent_grants {
        uuid id PK
        uuid patient_id FK
        uuid requested_by FK
        uuid grantor_user_id FK
        uuid recipient_user_id FK
        uuid recipient_workspace_id FK
        varchar purpose
        varchar status
        uuid consent_version_id FK
        uuid relationship_id FK
        uuid recorded_by FK
    }
    consent_scopes {
        uuid id PK
        uuid consent_id FK
        uuid record_id FK
    }
    consent_events {
        uuid id PK
        uuid consent_id FK
        uuid actor_user_id FK
    }
    share_links {
        uuid id PK
        uuid consent_id FK
        uuid created_by FK
    }
    share_link_records {
        uuid id PK
        uuid share_link_id FK
        uuid record_id FK
    }
    privacy_preferences {
        uuid id PK
        uuid user_id FK
    }
    data_subject_requests {
        uuid id PK
        uuid user_id FK
        uuid patient_id FK
        varchar status
        uuid handled_by FK
    }
    retention_rules {
        uuid id PK
        uuid approved_by FK
        varchar status
    }
    legal_holds {
        uuid id PK
        uuid patient_id FK
        uuid record_id FK
        uuid workspace_id FK
        uuid placed_by FK
        timestamptz starts_at
        uuid released_by FK
    }
    consent_versions {
        uuid id PK
        varchar title
        uuid published_by FK
    }
    consent_directives {
        uuid id PK
        uuid patient_id FK
        uuid record_id FK
        uuid created_by FK
        uuid lifted_by FK
    }
```

### 16. Governance (11 tables)

Policies, compliance, quality, risk, clinical safety, incidents, complaints, disputes and corrective actions.

Tables: `governance_policies`, `compliance_assessments`, `assurance_reviews`, `quality_events`, `risk_register`, `clinical_safety_cases`, `incidents`, `ai_governance_reviews`, `complaints`, `disputes`, `corrective_actions`.

```mermaid
erDiagram
    documents |o--o{ governance_policies : "document"
    documents |o--o{ compliance_assessments : "document"
    patient_records |o--o{ clinical_safety_cases : "record"
    documents |o--o{ ai_governance_reviews : "evidence_document"
    patients |o--o{ complaints : "patient"
    complaints |o--o{ disputes : "complaint"
    invoices |o--o{ disputes : "invoice"
    payments |o--o{ disputes : "payment"
    incidents |o--o{ corrective_actions : "incident"
    quality_events |o--o{ corrective_actions : "quality_event"
    risk_register |o--o{ corrective_actions : "risk"
    compliance_assessments |o--o{ corrective_actions : "assessment"
    governance_policies {
        uuid id PK
        uuid workspace_id FK
        varchar title
        uuid document_id FK
        uuid approved_by FK
        varchar status
    }
    compliance_assessments {
        uuid id PK
        uuid workspace_id FK
        uuid assessor_id FK
        uuid document_id FK
        varchar status
    }
    assurance_reviews {
        uuid id PK
        uuid workspace_id FK
        uuid reviewer_id FK
    }
    quality_events {
        uuid id PK
        uuid workspace_id FK
        varchar category
        varchar title
        uuid reported_by FK
        varchar status
    }
    risk_register {
        uuid id PK
        uuid workspace_id FK
        varchar title
        uuid owner_id FK
        varchar status
    }
    clinical_safety_cases {
        uuid id PK
        uuid workspace_id FK
        uuid record_id FK
        varchar title
        uuid written_by FK
        uuid approved_by FK
        varchar status
    }
    incidents {
        uuid id PK
        uuid workspace_id FK
        varchar category
        varchar title
        uuid reported_by FK
        uuid owner_id FK
        varchar status
    }
    ai_governance_reviews {
        uuid id PK
        uuid reviewer_id FK
        uuid evidence_document_id FK
    }
    complaints {
        uuid id PK
        uuid workspace_id FK
        uuid submitted_by FK
        uuid patient_id FK
        varchar category
        uuid assigned_to FK
        varchar status
    }
    disputes {
        uuid id PK
        uuid complaint_id FK
        uuid invoice_id FK
        uuid payment_id FK
        uuid workspace_id FK
        uuid raised_by FK
        uuid decided_by FK
        varchar status
    }
    corrective_actions {
        uuid id PK
        uuid incident_id FK
        uuid quality_event_id FK
        uuid risk_id FK
        uuid assessment_id FK
        varchar title
        uuid owner_id FK
        uuid verified_by FK
        varchar status
    }
```

### 17. Analytics (1 tables)

Approved report runs with privacy thresholds.

Tables: `analytics_report_runs`.

```mermaid
erDiagram
    documents |o--o{ analytics_report_runs : "document"
    analytics_report_runs {
        uuid id PK
        uuid workspace_id FK
        uuid requested_by FK
        varchar purpose
        uuid document_id FK
        varchar status
    }
```

### 18. ContentManagement (10 tables)

Public content: pages, articles, announcements, banners, featured items, pictures, SEO, job openings and health Q&A.

Tables: `content_pages`, `articles`, `announcements`, `banners`, `featured_content`, `media_assets`, `seo_metadata`, `job_openings`, `health_questions`, `health_answers`.

```mermaid
erDiagram
    users ||--o{ content_pages : "author"
    users ||--o{ articles : "author"
    professionals |o--o{ articles : "medical_reviewer"
    specialties |o--o{ articles : "specialty"
    media_assets |o--o{ articles : "cover_media"
    media_assets |o--o{ banners : "media"
    content_pages |o--o{ featured_content : "page"
    articles |o--o{ featured_content : "article"
    provider_profiles |o--o{ featured_content : "provider_profile"
    documents ||--o| media_assets : "document"
    content_pages |o--o| seo_metadata : "page"
    articles |o--o| seo_metadata : "article"
    users ||--o{ health_questions : "asked_by"
    specialties |o--o{ health_questions : "specialty"
    health_questions ||--o{ health_answers : "question"
    professionals ||--o{ health_answers : "professional"
    content_pages {
        uuid id PK
        varchar slug
        varchar title
        uuid author_id FK
    }
    articles {
        uuid id PK
        varchar category
        varchar slug
        varchar title
        uuid author_id FK
        uuid medical_reviewer_id FK
        uuid specialty_id FK
        uuid cover_media_id FK
    }
    announcements {
        uuid id PK
        uuid workspace_id FK
        varchar title
        uuid created_by FK
        timestamptz starts_at
        varchar status
    }
    banners {
        uuid id PK
        varchar title
        uuid media_id FK
        timestamptz starts_at
        varchar status
    }
    featured_content {
        uuid id PK
        uuid page_id FK
        uuid article_id FK
        uuid provider_profile_id FK
        timestamptz starts_at
        varchar status
    }
    media_assets {
        uuid id PK
        uuid document_id FK
        varchar purpose
    }
    seo_metadata {
        uuid id PK
        uuid page_id FK
        uuid article_id FK
        varchar title
    }
    job_openings {
        uuid id PK
        varchar slug
        varchar title
    }
    health_questions {
        uuid id PK
        uuid asked_by FK
        uuid specialty_id FK
        varchar title
        uuid moderated_by FK
    }
    health_answers {
        uuid id PK
        uuid question_id FK
        uuid professional_id FK
    }
```

### 19. SharedServices (20 tables)

Files, notifications and their templates, messaging, support, workflows, webhooks, search words and the outbox.

Tables: `documents`, `document_records`, `communication_preferences`, `notifications`, `message_threads`, `message_participants`, `messages`, `workflow_instances`, `workflow_steps`, `webhook_subscriptions`, `webhook_deliveries`, `support_tickets`, `support_messages`, `notification_deliveries`, `outbox_events`, `message_attachments`, `private_object_writes`, `contact_messages`, `notification_templates`, `search_synonyms`.

```mermaid
erDiagram
    patients |o--o{ documents : "patient"
    documents ||--o{ document_records : "document"
    patient_records ||--o{ document_records : "record"
    users ||--o{ communication_preferences : "user"
    users ||--o{ notifications : "user"
    patients ||--o{ message_threads : "patient"
    appointments |o--o{ message_threads : "appointment"
    message_threads ||--o{ message_participants : "thread"
    users ||--o{ message_participants : "user"
    message_threads ||--o{ messages : "thread"
    workflow_instances ||--o{ workflow_steps : "instance"
    system_connections ||--o{ webhook_subscriptions : "connection"
    webhook_subscriptions ||--o{ webhook_deliveries : "subscription"
    outbox_events ||--o{ webhook_deliveries : "outbox_event"
    support_tickets ||--o{ support_messages : "ticket"
    users ||--o{ support_messages : "author"
    notifications ||--o{ notification_deliveries : "notification"
    messages ||--o{ message_attachments : "message"
    documents ||--o{ message_attachments : "document"
    specialties |o--o{ search_synonyms : "specialty"
    service_catalog |o--o{ search_synonyms : "service"
    test_catalog |o--o{ search_synonyms : "test"
    documents {
        uuid id PK
        uuid patient_id FK
        uuid workspace_id FK
        uuid uploaded_by FK
        varchar title
        varchar document_type
        varchar status
    }
    document_records {
        uuid id PK
        uuid document_id FK
        uuid record_id FK
    }
    communication_preferences {
        uuid id PK
        uuid user_id FK
        varchar category
        varchar channel
    }
    notifications {
        uuid id PK
        uuid user_id FK
        varchar category
        varchar template_key
    }
    message_threads {
        uuid id PK
        uuid workspace_id FK
        uuid patient_id FK
        uuid appointment_id FK
        varchar status
    }
    message_participants {
        uuid id PK
        uuid thread_id FK
        uuid user_id FK
        varchar status
    }
    messages {
        uuid id PK
        uuid thread_id FK
        uuid sender_id FK
    }
    workflow_instances {
        uuid id PK
        uuid workspace_id FK
        varchar workflow_key
        uuid started_by FK
        varchar status
    }
    workflow_steps {
        uuid id PK
        uuid instance_id FK
        uuid assigned_to FK
        uuid completed_by FK
        varchar status
    }
    webhook_subscriptions {
        uuid id PK
        uuid connection_id FK
        varchar status
    }
    webhook_deliveries {
        uuid id PK
        uuid subscription_id FK
        uuid outbox_event_id FK
        varchar status
    }
    support_tickets {
        uuid id PK
        uuid requester_id FK
        uuid workspace_id FK
        varchar category
        varchar priority
        varchar status
    }
    support_messages {
        uuid id PK
        uuid ticket_id FK
        uuid author_id FK
    }
    notification_deliveries {
        uuid id PK
        uuid notification_id FK
        varchar channel
        varchar status
    }
    outbox_events {
        uuid id PK
    }
    message_attachments {
        uuid id PK
        uuid message_id FK
        uuid document_id FK
    }
    private_object_writes {
        uuid id PK
    }
    contact_messages {
        uuid id PK
        varchar name
        varchar status
    }
    notification_templates {
        uuid id PK
        varchar template_key
        varchar channel
        varchar status
    }
    search_synonyms {
        uuid id PK
        varchar term
        uuid specialty_id FK
        uuid service_id FK
        uuid test_id FK
        varchar status
    }
```

## Build order

The waves in [project-mvp.md](../product/project-mvp.md) build the MVP tables first. After that,
one domain at a time, each finished with tests:

1. Discovery depth: profile, facility and search additions, `consultation_fees`, reviews.
2. Patient health: `health_profiles`, family history, goals, reminders, statements,
   immunization recommendations, questionnaires.
3. Commerce: orders with prescriptions and delivery, promotions, payments, refunds, invoices.
4. Hospital operations and diagnostics work queues.
5. Care programs, home care and medical response.
6. Finance back office, supply chain, insurance and subscriptions.
7. Interoperability, analytics, AI (only after verification) and content.

## Decisions for the owner

1. Public doctor gender: designed as opt-in per professional. Keep it?
2. Wallet and referral rewards: designed as non-cash credit only. Keep them, or leave them out?
3. Public health Q&A: needs a moderation team. Keep it in v1.0?
4. Merge `family_members` into `patient_contacts`, and `patient_delegates` into
   `patient_relationships`, when those tables are migrated.
5. PostGIS on Neon for "near me" (Neon supports the extension). Approve enabling it.
6. Saved payment methods: **kept** (owner, 19 December 2026). They need bKash tokenized checkout and a card gateway that issues tokens; only gateway tokens are stored.
7. Chamber serial numbers: **shown on every appointment** beside the exact time (owner, 19 December 2026). `appointments.serial_number` is set at booking for every appointment, numbered per slot.

## Sources

- [HL7 FHIR R4 Appointment](https://hl7.org/fhir/R4/Appointment.html) and the FHIR resource
  index for the scheduling, clinical and administrative resources named above.
- [Practo review pages](https://www.practo.com/bangalore/hospital/dr-l-h-hiranandani-hospital-powai1/reviews)
  for ratings by topic.
- [Doctolib features (GetApp)](https://www.getapp.com/physical-therapy-software/a/doctolib) for
  intake forms, portal and messaging.
- [Zocdoc (Capterra)](https://www.capterra.com/p/10032407/Zocdoc/) for real-time availability and
  video visits.
- [DocTime](https://app.doctime.com.bd) and
  [Financial Express on telemedicine in Bangladesh](https://thefinancialexpress.com.bd/lifestyle/can-telemedicine-reshape-peoples-healthcare-experience)
  for BMDC-verified doctors and bKash, Nagad and Rocket payments.
