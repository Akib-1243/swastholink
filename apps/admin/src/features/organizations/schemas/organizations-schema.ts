import { z } from "zod"

const STATUSES = [
  "active",
  "inactive",
  "invited",
  "revoked",
  "suspended",
] as const

/** Filters of the organizations register; bad values fall back to their defaults. */
export const organizationsFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type OrganizationsFilters = z.infer<typeof organizationsFiltersSchema>

export function parseOrganizationsFilters(input: {
  search: string
  status: string
  page: number
}): OrganizationsFilters {
  return organizationsFiltersSchema.parse(input)
}
