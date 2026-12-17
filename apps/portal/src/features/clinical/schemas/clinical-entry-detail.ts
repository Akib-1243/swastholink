import { z } from "zod"
import type { ClinicalEntryKind } from "./clinical-entry-list"

export type { ClinicalEntryKind }

const recordSchema = z.object({
  id: z.guid(),
  status: z.enum(["final", "amended", "entered_in_error"]),
  version: z.int().positive(),
  eventAt: z.iso.datetime(),
  sourceKind: z.enum(["clinician", "external_system"]),
  source: z
    .object({
      system: z.string().nullable(),
    })
    .nullable(),
  author: z
    .object({
      name: z.string().nullable(),
    })
    .nullable(),
  workspace: z.object({
    id: z.guid(),
    name: z.string(),
  }),
})

const conditionSchema = z.object({
  id: z.guid(),
  display: z.string(),
  clinicalStatus: z.enum(["active", "inactive", "resolved"]),
  onsetDate: z.string().nullable(),
  note: z.string().nullable(),
  record: recordSchema,
})

const procedureSchema = z.object({
  id: z.guid(),
  display: z.string(),
  clinicalStatus: z.enum(["active", "inactive", "resolved"]),
  note: z.string().nullable(),
  record: recordSchema,
})

const immunizationSchema = z.object({
  id: z.guid(),
  display: z.string(),
  clinicalStatus: z.enum(["active", "inactive", "resolved"]),
  manufacturer: z.string().nullable(),
  record: recordSchema,
})

const carePlanSchema = z.object({
  id: z.guid(),
  title: z.string(),
  goalText: z.string().nullable(),
  startsOn: z.string().nullable(),
  endsOn: z.string().nullable(),
  record: recordSchema,
})

export type ClinicalEntryDetail = Readonly<
  | z.infer<typeof conditionSchema>
  | z.infer<typeof procedureSchema>
  | z.infer<typeof immunizationSchema>
  | z.infer<typeof carePlanSchema>
>

/** The fields each kind shows, so a page reads them without narrowing a union. */
export interface ClinicalEntryFields {
  readonly title: string
  readonly clinicalStatus: "active" | "inactive" | "resolved" | null
  readonly onsetDate: string | null
  readonly goalText: string | null
  readonly startsOn: string | null
  readonly endsOn: string | null
  readonly note: string | null
  readonly manufacturer: string | null
}

const schemaFor = (kind: ClinicalEntryKind) => {
  switch (kind) {
    case "condition":
      return conditionSchema
    case "procedure":
      return procedureSchema
    case "immunization":
      return immunizationSchema
    case "care_plan":
      return carePlanSchema
  }
}

export function parseClinicalEntryDetail(
  value: unknown,
  kind: ClinicalEntryKind
): ClinicalEntryDetail {
  return schemaFor(kind).parse(value)
}

/** Flattens an entry into the fields a page shows, so no union narrowing is needed. */
export function clinicalEntryFields(
  entry: ClinicalEntryDetail
): ClinicalEntryFields {
  const title =
    "display" in entry
      ? entry.display
      : "title" in entry
        ? entry.title
        : "Entry"

  return {
    title,
    clinicalStatus: "clinicalStatus" in entry ? entry.clinicalStatus : null,
    onsetDate: "onsetDate" in entry ? entry.onsetDate : null,
    goalText: "goalText" in entry ? entry.goalText : null,
    startsOn: "startsOn" in entry ? entry.startsOn : null,
    endsOn: "endsOn" in entry ? entry.endsOn : null,
    note: "note" in entry ? entry.note : null,
    manufacturer: "manufacturer" in entry ? entry.manufacturer : null,
  }
}
