import { z } from "zod"

export type HealthRecordKind = "diagnosis" | "allergy"

const recordStatus = z.enum(["active", "inactive", "resolved"])

const baseSchema = z.object({
  id: z.guid(),
  record: z.object({
    status: z.enum(["final", "amended", "entered_in_error"]),
    sourceKind: z.enum(["clinician", "external_system"]),
    source: z
      .object({
        system: z.string().nullable(),
      })
      .nullable(),
    eventAt: z.iso.datetime(),
  }),
})

const diagnosisSchema = baseSchema.extend({
  display: z.string(),
  clinicalStatus: recordStatus,
})

const allergySchema = baseSchema.extend({
  substance: z.string(),
  reaction: z.string().nullable(),
  criticality: z.enum(["low", "high", "unable_to_assess"]).nullable(),
  clinicalStatus: recordStatus,
})

export type HealthRecordListItem = Readonly<
  z.infer<typeof diagnosisSchema> | z.infer<typeof allergySchema>
>

export interface HealthRecordListResult {
  readonly data: readonly HealthRecordListItem[]
  readonly hasNext: boolean
}

export function parseHealthRecordList(
  value: unknown,
  kind: HealthRecordKind,
  page: number,
  perPage: number
): HealthRecordListResult {
  const itemSchema = kind === "diagnosis" ? diagnosisSchema : allergySchema
  const { data, meta } = z
    .object({
      data: z
        .array(itemSchema)
        .max(perPage)
        .refine(
          (rows) => new Set(rows.map(({ id }) => id)).size === rows.length
        ),
      meta: z.object({
        page: z.literal(page),
        per_page: z.literal(perPage),
        total: z.int().nonnegative(),
      }),
    })
    .parse(value)

  return {
    data,
    hasNext: meta.total > page * perPage,
  }
}
