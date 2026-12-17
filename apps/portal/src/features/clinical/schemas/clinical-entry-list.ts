import { z } from "zod"

/** The clinical entry kinds this screen lists. */
export type ClinicalEntryKind =
  | "condition"
  | "procedure"
  | "immunization"
  | "care_plan"

const recordStatus = z.enum(["active", "inactive", "resolved"])

const recordStatusEnum = z.enum(["final", "amended", "entered_in_error"])

const baseSchema = z.object({
  id: z.guid(),
  record: z.object({
    status: recordStatusEnum,
    sourceKind: z.enum(["clinician", "external_system"]),
    source: z
      .object({
        system: z.string().nullable(),
      })
      .nullable(),
    eventAt: z.iso.datetime(),
  }),
})

const conditionSchema = baseSchema.extend({
  display: z.string(),
  clinicalStatus: recordStatus,
  onsetDate: z.string().nullable(),
  note: z.string().nullable(),
})

const procedureSchema = baseSchema.extend({
  display: z.string(),
  clinicalStatus: recordStatus,
  note: z.string().nullable(),
})

const immunizationSchema = baseSchema.extend({
  display: z.string(),
  clinicalStatus: recordStatus,
  manufacturer: z.string().nullable(),
})

const carePlanSchema = baseSchema.extend({
  title: z.string(),
  goalText: z.string().nullable(),
  startsOn: z.string().nullable(),
  endsOn: z.string().nullable(),
})

export type ClinicalEntryListItem = Readonly<
  | z.infer<typeof conditionSchema>
  | z.infer<typeof procedureSchema>
  | z.infer<typeof immunizationSchema>
  | z.infer<typeof carePlanSchema>
>

export interface ClinicalEntryListResult {
  readonly data: readonly ClinicalEntryListItem[]
  readonly hasNext: boolean
}

/** The fields each kind shows, so a list reads them without narrowing a union. */
export interface ClinicalEntryListFields {
  readonly title: string
  readonly clinicalStatus: "active" | "inactive" | "resolved" | null
  readonly onsetDate: string | null
  readonly goalText: string | null
  readonly startsOn: string | null
  readonly endsOn: string | null
  readonly note: string | null
  readonly manufacturer: string | null
}

/** Flattens an entry into the fields a list shows. */
export function clinicalEntryListFields(
  entry: ClinicalEntryListItem
): ClinicalEntryListFields {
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

const itemSchemaFor = (kind: ClinicalEntryKind) => {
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

export function parseClinicalEntryList(
  value: unknown,
  kind: ClinicalEntryKind,
  page: number,
  perPage: number
): ClinicalEntryListResult {
  const { data, meta } = z
    .object({
      data: z
        .array(itemSchemaFor(kind))
        .max(perPage)
        .refine(
          (rows) => new Set(rows.map(({ id }) => id)).size === rows.length
        ),
      meta: z.object({
        page: z.literal(page),
        perPage: z.literal(perPage),
        total: z.int().nonnegative(),
      }),
    })
    .parse(value)

  return {
    data,
    hasNext: meta.total > page * perPage,
  }
}
