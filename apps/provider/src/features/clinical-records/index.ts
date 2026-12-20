// Barrels are pulled into every client module that imports them. Exporting a
// server component here drags `server-only` (and `next/headers`) into the
// browser bundle and fails the build. Server-rendered workspace lists live in
// `@/features/clinical-workspace`, whose barrel only server pages import.
export { AllergyList } from "./components/allergy-list"
export { ClinicalNoteForm } from "./components/clinical-note-form"
export { DiagnosisList } from "./components/diagnosis-list"
export { EncounterDetails } from "./components/encounter-details"
export { EncounterList } from "./components/encounter-list"
export { ObservationList } from "./components/observation-list"
export { ObservationSummary } from "./components/observation-summary"
export { ClinicalCollaborationView } from "./components/collaboration-view"
export { ClinicalProceduresView } from "./components/procedures-view"
export { EncounterChart } from "./components/encounter-chart"
export {
  AmendmentHistory,
  CorrectionPanel,
  amendmentReasonLabels,
  amendmentReasons,
  correctionApi,
} from "./components/correction-panel"
