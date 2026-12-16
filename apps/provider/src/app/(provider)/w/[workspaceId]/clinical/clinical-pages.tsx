"use client"
import { Records } from "@/features/workspace/records"

export function ClinicalAllergiesPage() {
  return <Records kind="allergies" />
}

export function ClinicalDiagnosesPage() {
  return <Records kind="diagnoses" />
}

export function ClinicalEncountersPage() {
  return <Records kind="encounters" />
}

export function ClinicalEncounterDetailPage() {
  return <Records kind="encounters" title="Encounter details" />
}

export function ClinicalNotesPage() {
  return <Records kind="clinical-notes" />
}

export function ClinicalObservationsPage() {
  return <Records kind="observations" />
}
