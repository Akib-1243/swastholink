# CareDelivery — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Appointments

Implementation boundary: `services/api/app/Modules/CareDelivery/Appointments`.
Owned table definitions: appointments (SL-DB-053)

Appointments owns booking and appointment state transitions. It reserves and releases availability through the Scheduling module within the same request transaction.

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-175   | `GET /api/v1/appointments`                  | List scoped records              |
| SL-API-176   | `GET /api/v1/appointments/{id}`             | Read scoped record               |
| SL-API-177   | `POST /api/v1/appointments`                 | Create authorized record/request |
| SL-API-178   | `POST /api/v1/appointments/{id}/confirm`    | {id}/confirm                     |
| SL-API-179   | `POST /api/v1/appointments/{id}/cancel`     | {id}/cancel                      |
| SL-API-180   | `POST /api/v1/appointments/{id}/reschedule` | {id}/reschedule                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Scheduling

Implementation boundary: `services/api/app/Modules/CareDelivery/Scheduling`.
Owned table definitions: schedules (SL-DB-051), schedule_slots (SL-DB-052), schedule_rules (SL-DB-261), schedule_exceptions (SL-DB-262)

Scheduling handles the existing provider schedule routes and owns schedule availability changes. It uses appointment state to prevent changes to a booked schedule and to preserve the existing double-booking rules.

| Operation ID | Method/path                        | Purpose                           |
| ------------ | ---------------------------------- | --------------------------------- |
| SL-API-181   | `GET /api/v1/schedules`            | List scoped records               |
| SL-API-182   | `GET /api/v1/schedules/{id}`       | Read scoped record                |
| SL-API-183   | `POST /api/v1/schedules`           | Create authorized record/request  |
| SL-API-184   | `PATCH /api/v1/schedules/{id}`     | Update allowlisted mutable fields |
| SL-API-185   | `GET /api/v1/schedules/{id}/slots` | {id}/slots                        |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Consultations

Implementation boundary: `services/api/app/Modules/CareDelivery/Consultations`.
Owned table definitions: consultations (SL-DB-054)

| Operation ID | Method/path                                | Purpose                          |
| ------------ | ------------------------------------------ | -------------------------------- |
| SL-API-186   | `GET /api/v1/consultations`                | List scoped records              |
| SL-API-187   | `GET /api/v1/consultations/{id}`           | Read scoped record               |
| SL-API-188   | `POST /api/v1/consultations`               | Create authorized record/request |
| SL-API-189   | `POST /api/v1/consultations/{id}/complete` | {id}/complete                    |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Telehealth

Implementation boundary: `services/api/app/Modules/CareDelivery/Telehealth`.
Owned table definitions: telehealth_sessions (SL-DB-055)

| Operation ID | Method/path                                       | Purpose             |
| ------------ | ------------------------------------------------- | ------------------- |
| SL-API-190   | `GET /api/v1/care-delivery/telehealth`            | List scoped records |
| SL-API-191   | `GET /api/v1/care-delivery/telehealth/{id}`       | Read scoped record  |
| SL-API-192   | `POST /api/v1/care-delivery/telehealth/{id}/join` | {id}/join           |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CareCoordination

Implementation boundary: `services/api/app/Modules/CareDelivery/CareCoordination`.
Owned table definitions: care_coordination_cases (SL-DB-056)

| Operation ID | Method/path                                        | Purpose                          |
| ------------ | -------------------------------------------------- | -------------------------------- |
| SL-API-193   | `GET /api/v1/care-delivery/care-coordination`      | List scoped records              |
| SL-API-194   | `GET /api/v1/care-delivery/care-coordination/{id}` | Read scoped record               |
| SL-API-195   | `POST /api/v1/care-delivery/care-coordination`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CarePrograms

Implementation boundary: `services/api/app/Modules/CareDelivery/CarePrograms`.
Owned table definitions: care_programs (SL-DB-057)

| Operation ID | Method/path                                    | Purpose                          |
| ------------ | ---------------------------------------------- | -------------------------------- |
| SL-API-196   | `GET /api/v1/care-delivery/care-programs`      | List scoped records              |
| SL-API-197   | `GET /api/v1/care-delivery/care-programs/{id}` | Read scoped record               |
| SL-API-198   | `POST /api/v1/care-delivery/care-programs`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CareEnrollment

Implementation boundary: `services/api/app/Modules/CareDelivery/CareEnrollment`.
Owned table definitions: care_enrollments (SL-DB-058)

| Operation ID | Method/path                                      | Purpose                          |
| ------------ | ------------------------------------------------ | -------------------------------- |
| SL-API-199   | `GET /api/v1/care-delivery/care-enrollment`      | List scoped records              |
| SL-API-200   | `GET /api/v1/care-delivery/care-enrollment/{id}` | Read scoped record               |
| SL-API-201   | `POST /api/v1/care-delivery/care-enrollment`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CareEpisodes

Implementation boundary: `services/api/app/Modules/CareDelivery/CareEpisodes`.
Owned table definitions: care_episodes (SL-DB-059)

| Operation ID | Method/path                                    | Purpose                          |
| ------------ | ---------------------------------------------- | -------------------------------- |
| SL-API-202   | `GET /api/v1/care-delivery/care-episodes`      | List scoped records              |
| SL-API-203   | `GET /api/v1/care-delivery/care-episodes/{id}` | Read scoped record               |
| SL-API-204   | `POST /api/v1/care-delivery/care-episodes`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Caregivers

Implementation boundary: `services/api/app/Modules/CareDelivery/Caregivers`.
Owned table definitions: caregiver_assignments (SL-DB-060)

| Operation ID | Method/path                                 | Purpose             |
| ------------ | ------------------------------------------- | ------------------- |
| SL-API-205   | `GET /api/v1/care-delivery/caregivers`      | List scoped records |
| SL-API-206   | `GET /api/v1/care-delivery/caregivers/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CareVisits

Implementation boundary: `services/api/app/Modules/CareDelivery/CareVisits`.
Owned table definitions: care_visits (SL-DB-061)

| Operation ID | Method/path                                  | Purpose                          |
| ------------ | -------------------------------------------- | -------------------------------- |
| SL-API-207   | `GET /api/v1/care-delivery/care-visits`      | List scoped records              |
| SL-API-208   | `GET /api/v1/care-delivery/care-visits/{id}` | Read scoped record               |
| SL-API-209   | `POST /api/v1/care-delivery/care-visits`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CareTasks

Implementation boundary: `services/api/app/Modules/CareDelivery/CareTasks`.
Owned table definitions: care_tasks (SL-DB-062)

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-210   | `GET /api/v1/care-delivery/care-tasks`      | List scoped records              |
| SL-API-211   | `GET /api/v1/care-delivery/care-tasks/{id}` | Read scoped record               |
| SL-API-212   | `POST /api/v1/care-delivery/care-tasks`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HomeCare

Implementation boundary: `services/api/app/Modules/CareDelivery/HomeCare`.
Owned table definitions: home_care_plans (SL-DB-063)

| Operation ID | Method/path                                | Purpose                          |
| ------------ | ------------------------------------------ | -------------------------------- |
| SL-API-213   | `GET /api/v1/care-delivery/home-care`      | List scoped records              |
| SL-API-214   | `GET /api/v1/care-delivery/home-care/{id}` | Read scoped record               |
| SL-API-215   | `POST /api/v1/care-delivery/home-care`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Rehabilitation

Implementation boundary: `services/api/app/Modules/CareDelivery/Rehabilitation`.
Owned table definitions: rehabilitation_sessions (SL-DB-064)

| Operation ID | Method/path                                     | Purpose                          |
| ------------ | ----------------------------------------------- | -------------------------------- |
| SL-API-216   | `GET /api/v1/care-delivery/rehabilitation`      | List scoped records              |
| SL-API-217   | `GET /api/v1/care-delivery/rehabilitation/{id}` | Read scoped record               |
| SL-API-218   | `POST /api/v1/care-delivery/rehabilitation`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MedicationSupport

Implementation boundary: `services/api/app/Modules/CareDelivery/MedicationSupport`.
Owned table definitions: medication_support_tasks (SL-DB-065)

| Operation ID | Method/path                                         | Purpose                          |
| ------------ | --------------------------------------------------- | -------------------------------- |
| SL-API-219   | `GET /api/v1/care-delivery/medication-support`      | List scoped records              |
| SL-API-220   | `GET /api/v1/care-delivery/medication-support/{id}` | Read scoped record               |
| SL-API-221   | `POST /api/v1/care-delivery/medication-support`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PatientEngagement

Implementation boundary: `services/api/app/Modules/CareDelivery/PatientEngagement`.
Owned table definitions: patient_engagement_events (SL-DB-066)

| Operation ID | Method/path                                         | Purpose                          |
| ------------ | --------------------------------------------------- | -------------------------------- |
| SL-API-222   | `GET /api/v1/care-delivery/patient-engagement`      | List scoped records              |
| SL-API-223   | `GET /api/v1/care-delivery/patient-engagement/{id}` | Read scoped record               |
| SL-API-224   | `POST /api/v1/care-delivery/patient-engagement`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## FollowUps

Implementation boundary: `services/api/app/Modules/CareDelivery/FollowUps`.
Owned table definitions: follow_ups (SL-DB-067)

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-225   | `GET /api/v1/care-delivery/follow-ups`      | List scoped records              |
| SL-API-226   | `GET /api/v1/care-delivery/follow-ups/{id}` | Read scoped record               |
| SL-API-227   | `POST /api/v1/care-delivery/follow-ups`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CareEscalations

Implementation boundary: `services/api/app/Modules/CareDelivery/CareEscalations`.
Owned table definitions: care_escalations (SL-DB-068)

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-228   | `GET /api/v1/care-delivery/care-escalations`      | List scoped records              |
| SL-API-229   | `GET /api/v1/care-delivery/care-escalations/{id}` | Read scoped record               |
| SL-API-230   | `POST /api/v1/care-delivery/care-escalations`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## CareTransitions

Implementation boundary: `services/api/app/Modules/CareDelivery/CareTransitions`.
Owned table definitions: care_transitions (SL-DB-069)

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-231   | `GET /api/v1/care-delivery/care-transitions`      | List scoped records              |
| SL-API-232   | `GET /api/v1/care-delivery/care-transitions/{id}` | Read scoped record               |
| SL-API-233   | `POST /api/v1/care-delivery/care-transitions`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
