import { z } from "zod"

const STATUSES = [
  "active",
  "approved",
  "archived",
  "closed",
  "draft",
  "in_progress",
  "inactive",
  "investigating",
  "mitigating",
  "open",
  "resolved",
  "retired",
] as const

/** Filters of the governance register; bad values fall back to their defaults. */
export const governanceFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type GovernanceFilters = z.infer<typeof governanceFiltersSchema>

export function parseGovernanceFilters(input: {
  search: string
  status: string
  page: number
}): GovernanceFilters {
  return governanceFiltersSchema.parse(input)
}
