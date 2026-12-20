import { z } from "zod"

const STATUSES = [
  "active",
  "closed",
  "draft",
  "expired",
  "inactive",
  "revoked",
  "suspended",
] as const

/** Filters of the security register; bad values fall back to their defaults. */
export const securityFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type SecurityFilters = z.infer<typeof securityFiltersSchema>

export function parseSecurityFilters(input: {
  search: string
  status: string
  page: number
}): SecurityFilters {
  return securityFiltersSchema.parse(input)
}
