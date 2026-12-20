import { z } from "zod"

const STATUSES = [
  "active",
  "completed",
  "draft",
  "failed",
  "inactive",
  "matched",
  "pending",
  "rejected",
  "revoked",
  "running",
] as const

/** Filters of the integration register; bad values fall back to their defaults. */
export const interoperabilityFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type InteroperabilityFilters = z.infer<
  typeof interoperabilityFiltersSchema
>

export function parseInteroperabilityFilters(input: {
  search: string
  status: string
  page: number
}): InteroperabilityFilters {
  return interoperabilityFiltersSchema.parse(input)
}
