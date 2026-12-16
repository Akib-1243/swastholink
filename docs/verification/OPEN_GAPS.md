# Remaining gaps — no production claim

| Gap                              | Required completion                                                                                                                             |
| -------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| 465 page records                 | Exact field, validation, state transition, permission and approved API bindings; candidate matches are not bindings.                            |
| 765 Laravel and 18 AI operations | Approve concrete request/response schemas, statuses, authorization and examples. Inventory OpenAPI deliberately has no release success schemas. |
| 276 proposed tables              | Reconcile actual migrations, constraints, FK, indexes, state enums and precision; execute and test migrations in isolated DB.                   |
| 215 modules                      | Confirm domain ownership, actual code, integration and tests.                                                                                   |
| 12 products                      | Finalize commercial, workflow, clinical and partner policies.                                                                                   |
| Infrastructure                   | Approve vendor terms, architecture changes, budgets and actual hosting configuration.                                                           |
| Compliance                       | Qualified legal and clinical review; no verified compliance.                                                                                    |
| Historical structure             | Reconcile candidate paths against actual repository; no source code supplied.                                                                   |

Page records with nonempty literal read suggestions: 200/465. Explicit endpoint strings matched in integration prose: 2/465 (text matches only). All 465 require binding review, including pages that may be static. No fabricated field-level completion.

## Operations missing from the registry

Found on 2026-12-16 by comparing the operation registry with the data dictionary. Settle each one in the contract of its feature, and add an approved operation through [change control](../governance/CHANGE_CONTROL.md).

In 81 modules a record can be created and has several statuses, but the module has no operation to change the status. For example, a booking cannot be confirmed or cancelled. Another module or a background process may set some of these.

| Domain               | Modules                                                                                                                                                                                                                                                    |
| -------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Clinical             | `CarePlans`, `Referrals`                                                                                                                                                                                                                                   |
| CareDelivery         | `CareCoordination`, `CarePrograms`, `CareEnrollment`, `CareEpisodes`, `CareVisits`, `CareTasks`, `HomeCare`, `Rehabilitation`, `MedicationSupport`, `FollowUps`, `CareEscalations`, `CareTransitions`                                                      |
| Diagnostics          | `Laboratory`, `Imaging`, `SpecimenManagement`                                                                                                                                                                                                              |
| MedicationManagement | `MedicationDispensing`, `MedicationAdministration`, `MedicationReconciliation`, `MedicationSafety`, `Refills`                                                                                                                                              |
| HealthcareOperations | `OutpatientManagement`, `InpatientManagement`, `AdmissionManagement`, `DischargeManagement`, `TransferManagement`, `QueueManagement`, `BedManagement`, `WardManagement`, `EmergencyManagement`, `CriticalCare`, `OperatingRoomManagement`, `BloodServices` |
| MedicalResponse      | `ActiveResponses`, `ResponseAssignments`, `ResponseIncidents`, `MedicalTransfers`, `MedicalTransportation`, `MedicalHandovers`, `Responders`                                                                                                               |
| HealthcareAccess     | `Bookings`, `Reservations`, `Orders`                                                                                                                                                                                                                       |
| Finance              | `Estimates`, `Charges`, `Billing`, `Invoicing`, `Payments`, `Insurance`, `Reimbursements`, `Payables`, `Compensation`, `Commissions`, `Settlements`, `Accounting`                                                                                          |
| SupplyChain          | `Inventory`, `Batches`, `Procurement`, `Requisitions`, `PurchaseOrders`, `Receiving`, `StockTransfers`, `Distribution`, `Returns`, `Recalls`                                                                                                               |
| Intelligence         | `Conversations`, `Assistance`, `AssistedTasks`, `AssistedWorkflows`, `KnowledgeAccess`                                                                                                                                                                     |
| Privacy              | `DataSubjectRequests`                                                                                                                                                                                                                                      |
| Governance           | `QualityManagement`, `RiskManagement`, `ClinicalSafety`, `IncidentManagement`, `Complaints`, `Disputes`                                                                                                                                                    |
| SharedServices       | `Messaging`, `Workflow`, `Support`                                                                                                                                                                                                                         |

17 modules own a table but have only read operations. Name who writes the table. Some need no operation: `Audit`, for example, is written through its service by other modules.

| Domain           | Modules                                                    |
| ---------------- | ---------------------------------------------------------- |
| Platform         | `Locations`, `MasterData`, `Audit`                         |
| PersonalHealth   | `HealthMonitoring`, `PreventiveHealth`, `MaternalHealth`   |
| Clinical         | `ClinicalDecisionSupport`                                  |
| CareDelivery     | `Caregivers`                                               |
| Diagnostics      | `DiagnosticQuality`                                        |
| MedicalResponse  | `Readiness`                                                |
| Finance          | `Ledgers`, `FinancialReconciliation`, `FinancialReporting` |
| Interoperability | `DataTransformation`, `Reconciliation`                     |
| Intelligence     | `AIUsage`                                                  |
| Analytics        | `Reporting`                                                |
