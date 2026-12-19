import type { ClinicalRecordKind } from "@swastholink/contracts"

export const recordKindLabels = {
  encounter: "Encounter",
  clinical_note: "Clinical note",
  diagnosis: "Diagnosis",
  allergy: "Allergy",
  observation: "Observation",
  condition: "Condition",
  procedure: "Procedure",
  immunization: "Immunization",
  care_plan: "Care plan",
  diagnostic_report: "Diagnostic report",
  prescription: "Prescription",
  referral: "Referral",
  medication_reconciliation: "Medicine review",
} as const satisfies Readonly<Record<ClinicalRecordKind, string>>
