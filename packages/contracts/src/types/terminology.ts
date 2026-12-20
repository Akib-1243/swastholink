/** Cached national terminology namespaces, aligned to the Bangladesh Core FHIR IG. */
export type TerminologyNamespace = "icd11" | "loinc" | "ucum" | "dgda_drug"

export interface TerminologyConcept {
  readonly namespace: TerminologyNamespace
  readonly code: string
  readonly display: string
  readonly displayBn: string | null
  readonly release: string
  readonly status: "active" | "retired"
}
