import { z } from "zod"

const filled = z.string().refine((text) => text.trim() !== "")

export const reportStatusSchema = z.enum(["preliminary", "final"])

export type ReportStatus = Readonly<z.infer<typeof reportStatusSchema>>

/** The record's own status: a report can be corrected or withdrawn after it was final. */
export const recordStatusSchema = z.enum([
  "final",
  "amended",
  "entered_in_error",
])

const labReportSchema = z.object({
  id: z.guid(),
  title: filled,
  reportStatus: reportStatusSchema,
  issuedAt: z.iso.datetime().nullable(),
  record: z.object({ status: recordStatusSchema }),
})

export type LabReportListItem = Readonly<z.infer<typeof labReportSchema>>

export interface LabReportListResult {
  readonly data: readonly LabReportListItem[]
  readonly hasNext: boolean
}

/** Throws unless the answer is exactly the page that was asked for. */
export function parseLabReportList(
  value: unknown,
  page: number,
  perPage: number
): LabReportListResult {
  const { data, meta } = z
    .object({
      data: z
        .array(labReportSchema)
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
    .refine(
      ({ data: rows, meta: info }) =>
        rows.length === 0 || info.total >= (page - 1) * perPage + rows.length
    )
    .parse(value)

  return {
    data,
    hasNext: meta.total > page * perPage,
  }
}
