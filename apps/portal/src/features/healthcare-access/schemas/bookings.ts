import { z } from "zod"

const bookingSchema = z.object({
  id: z.guid(),
  version: z.int().positive(),
  patientId: z.guid(),
  workspaceId: z.guid(),
  serviceOfferingId: z.guid().nullable(),
  appointmentId: z.guid().nullable(),
  status: z.enum(["pending", "confirmed", "cancelled"]),
  patientNote: z.string().nullable(),
  createdAt: z.iso.datetime().nullable(),
})

export type BookingItem = z.infer<typeof bookingSchema>

export interface BookingListResult {
  readonly data: readonly BookingItem[]
  readonly hasNext: boolean
}

/** Reads the page of bookings the server returned. */
export function parseBookingList(
  value: unknown,
  page: number,
  perPage: number
): BookingListResult {
  const { data, meta } = z
    .object({
      data: z
        .array(bookingSchema)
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

/** Reads one booking. */
export function parseBookingDetail(value: unknown): BookingItem {
  return bookingSchema.parse(value)
}
