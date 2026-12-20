import { z } from "zod"

const STATUSES = [
  "approved",
  "cancelled",
  "declined",
  "draft",
  "failed",
  "issued",
  "overdue",
  "paid",
  "pending",
  "processed",
  "received",
  "reconciled",
  "refunded",
  "requires_action",
  "reversed",
  "settled",
  "void",
] as const

/** Filters of the finance register; bad values fall back to their defaults. */
export const financeFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type FinanceFilters = z.infer<typeof financeFiltersSchema>

export function parseFinanceFilters(input: {
  search: string
  status: string
  page: number
}): FinanceFilters {
  return financeFiltersSchema.parse(input)
}
