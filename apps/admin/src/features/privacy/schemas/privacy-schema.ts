import { z } from "zod"

const STATUSES = ["completed", "in_progress", "pending", "refused"] as const

/** Filters of the privacy register; bad values fall back to their defaults. */
export const privacyFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type PrivacyFilters = z.infer<typeof privacyFiltersSchema>

export function parsePrivacyFilters(input: {
  search: string
  status: string
  page: number
}): PrivacyFilters {
  return privacyFiltersSchema.parse(input)
}
