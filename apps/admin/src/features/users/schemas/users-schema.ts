import { z } from "zod"

const STATUSES = [
  "active",
  "approved",
  "closed",
  "inactive",
  "pending",
  "rejected",
  "submitted",
  "suspended",
  "verified",
  "withdrawn",
] as const

/** Filters of the users register; bad values fall back to their defaults. */
export const usersFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type UsersFilters = z.infer<typeof usersFiltersSchema>

export function parseUsersFilters(input: {
  search: string
  status: string
  page: number
}): UsersFilters {
  return usersFiltersSchema.parse(input)
}
