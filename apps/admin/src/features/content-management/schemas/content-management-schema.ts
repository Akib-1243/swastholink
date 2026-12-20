import { z } from "zod"

const STATUSES = ["archived", "draft", "published"] as const

/** Filters of the content register; bad values fall back to their defaults. */
export const contentManagementFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type ContentManagementFilters = z.infer<
  typeof contentManagementFiltersSchema
>

export function parseContentManagementFilters(input: {
  search: string
  status: string
  page: number
}): ContentManagementFilters {
  return contentManagementFiltersSchema.parse(input)
}
