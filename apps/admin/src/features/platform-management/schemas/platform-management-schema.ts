import { z } from "zod"

const STATUSES = ["active", "suspended"] as const

/** Filters of the platform register; bad values fall back to their defaults. */
export const platformManagementFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type PlatformManagementFilters = z.infer<
  typeof platformManagementFiltersSchema
>

export function parsePlatformManagementFilters(input: {
  search: string
  status: string
  page: number
}): PlatformManagementFilters {
  return platformManagementFiltersSchema.parse(input)
}
