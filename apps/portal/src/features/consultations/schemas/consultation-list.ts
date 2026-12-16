import { z } from "zod"

const filled = z.string().refine((text) => text.trim() !== "")

const consultationSchema = z.object({
  id: z.guid(),
  modality: filled,
  status: filled,
})

export type ConsultationListItem = Readonly<z.infer<typeof consultationSchema>>

export interface ConsultationList {
  readonly data: readonly ConsultationListItem[]
  readonly hasNext: boolean
}

/** Throws unless the answer is exactly the page that was asked for. */
export function parseConsultationList(
  value: unknown,
  page: number,
  perPage: number
): ConsultationList {
  const { data, meta } = z
    .object({
      data: z
        .array(consultationSchema)
        .max(perPage)
        .refine(
          (rows) => new Set(rows.map(({ id }) => id)).size === rows.length
        ),
      meta: z
        .object({
          page: z.literal(page),
          per_page: z.literal(perPage),
          total: z.int().nonnegative().optional(),
        })
        .optional(),
    })
    .refine(
      ({ data: rows, meta: info }) =>
        info?.total === undefined ||
        rows.length === 0 ||
        info.total >= (page - 1) * perPage + rows.length
    )
    .parse(value)

  return {
    data,
    hasNext:
      meta?.total === undefined
        ? data.length === perPage
        : meta.total > page * perPage,
  }
}
