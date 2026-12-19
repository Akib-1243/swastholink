import { z } from "zod"

const STATUSES = ["pending", "rejected", "verified"] as const

/** Filters of the providers register; bad values fall back to their defaults. */
export const providersFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type ProvidersFilters = z.infer<typeof providersFiltersSchema>

export function parseProvidersFilters(input: {
  search: string
  status: string
  page: number
}): ProvidersFilters {
  return providersFiltersSchema.parse(input)
}
