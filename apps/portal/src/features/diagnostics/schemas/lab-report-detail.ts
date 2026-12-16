import { z } from "zod"
import { recordStatusSchema, reportStatusSchema } from "./lab-report-list"

const filled = z.string().refine((text) => text.trim() !== "")

const observationSchema = z.object({
  id: z.guid(),
  display: filled,
  valueKind: z.enum(["numeric", "text", "boolean"]),
  value: z.union([z.string(), z.boolean()]),
  unit: z.string().nullable(),
  referenceRange: z.string().nullable(),
  interpretation: z
    .enum(["N", "A", "AA", "H", "HH", "L", "LL", "POS", "NEG", "IND"])
    .nullable(),
})

export type ObservationValue = Readonly<z.infer<typeof observationSchema>>

const labReportDetailSchema = z.object({
  id: z.guid(),
  title: filled,
  conclusion: z.string().nullable(),
  reportStatus: reportStatusSchema,
  issuedAt: z.iso.datetime().nullable(),
  record: z.object({ patientId: z.guid(), status: recordStatusSchema }),
  observationIds: z.array(z.guid()),
  results: z.array(
    z.object({
      record: z.object({
        id: z.guid(),
        recordKind: z.literal("observation"),
      }),
      content: observationSchema.nullable(),
    })
  ),
})

export type LabReportDetailData = Readonly<
  z.infer<typeof labReportDetailSchema>
>

/** Throws when the answer is not a readable report with its measured values. */
export function parseLabReportDetail(value: unknown): LabReportDetailData {
  return labReportDetailSchema.parse(value)
}
