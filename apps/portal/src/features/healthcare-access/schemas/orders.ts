import { z } from "zod"

const orderItemSchema = z.object({
  id: z.guid(),
  serviceId: z.guid().nullable(),
  description: z.string(),
  quantity: z.int().positive(),
  unitPriceMinor: z.int().nonnegative(),
  totalMinor: z.int().nonnegative(),
})

const orderSchema = z.object({
  id: z.guid(),
  version: z.int().positive(),
  patientId: z.guid(),
  workspaceId: z.guid(),
  orderedAt: z.iso.datetime().nullable(),
  currency: z.string().length(3),
  totalMinor: z.int().nonnegative(),
  status: z.enum(["placed", "accepted", "fulfilled", "cancelled"]),
  items: z.array(orderItemSchema),
  createdAt: z.iso.datetime().nullable(),
})

export type OrderItem = z.infer<typeof orderSchema>

export interface OrderListResult {
  readonly data: readonly OrderItem[]
  readonly hasNext: boolean
}

/** Reads the page of orders the server returned. */
export function parseOrderList(
  value: unknown,
  page: number,
  perPage: number
): OrderListResult {
  const { data, meta } = z
    .object({
      data: z
        .array(orderSchema)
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

/** Reads one order, with its lines. */
export function parseOrderDetail(value: unknown): OrderItem {
  return orderSchema.parse(value)
}
