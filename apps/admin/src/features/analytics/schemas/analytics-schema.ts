import { z } from "zod"

const STATUSES = [
  "completed",
  "failed",
  "pending",
  "processing",
  "requested",
] as const

/** Filters of the analytics register; bad values fall back to their defaults. */
export const analyticsFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type AnalyticsFilters = z.infer<typeof analyticsFiltersSchema>

export function parseAnalyticsFilters(input: {
  search: string
  status: string
  page: number
}): AnalyticsFilters {
  return analyticsFiltersSchema.parse(input)
}
