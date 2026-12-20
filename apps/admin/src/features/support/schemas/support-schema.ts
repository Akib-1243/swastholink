import { z } from "zod"

const STATUSES = [
  "acknowledged",
  "closed",
  "in_progress",
  "investigating",
  "open",
  "pending",
  "resolved",
] as const

/** Filters of the support register; bad values fall back to their defaults. */
export const supportFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type SupportFilters = z.infer<typeof supportFiltersSchema>

export function parseSupportFilters(input: {
  search: string
  status: string
  page: number
}): SupportFilters {
  return supportFiltersSchema.parse(input)
}
