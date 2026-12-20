import { z } from "zod"

const STATUSES = [
  "active",
  "cancelled",
  "closed",
  "collected",
  "completed",
  "confirmed",
  "dispatched",
  "en_route",
  "fulfilled",
  "in_progress",
  "investigating",
  "on_scene",
  "open",
  "pending",
  "processing",
  "requested",
  "resolved",
  "scheduled",
  "transporting",
  "waiting",
] as const

/** Filters of the operations register; bad values fall back to their defaults. */
export const operationsFiltersSchema = z.object({
  search: z.string().trim().max(120).catch(""),
  status: z.union([z.enum(STATUSES), z.literal("")]).catch(""),
  page: z.coerce.number().int().min(1).catch(1),
})

export type OperationsFilters = z.infer<typeof operationsFiltersSchema>

export function parseOperationsFilters(input: {
  search: string
  status: string
  page: number
}): OperationsFilters {
  return operationsFiltersSchema.parse(input)
}
