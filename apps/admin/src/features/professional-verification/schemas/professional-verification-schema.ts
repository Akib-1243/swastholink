import { z } from "zod"

const STATUSES = ["expired", "pending", "rejected", "verified"] as const

/** Filters of the professional verification register; bad values fall back to their defaults. */
export const professionalVerificationFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type ProfessionalVerificationFilters = z.infer<
  typeof professionalVerificationFiltersSchema
>

export function parseProfessionalVerificationFilters(input: {
  search: string
  status: string
  page: number
}): ProfessionalVerificationFilters {
  return professionalVerificationFiltersSchema.parse(input)
}
