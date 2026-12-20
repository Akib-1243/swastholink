import { z } from "zod"

/** The visit modes the booking schedule knows. */
export const VISIT_MODES = ["in_person", "video", "home"] as const

const DATE = /^\d{4}-\d{2}-\d{2}$/
const UUID_LIKE =
  /^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/

/** Filters of the open-times read; a bad value falls back to "not set". */
export const slotQuerySchema = z.object({
  professionalId: z.string().regex(UUID_LIKE).catch(""),
  date: z.string().regex(DATE).optional().catch(undefined),
  visitMode: z.enum(VISIT_MODES).optional().catch(undefined),
})

export type SlotQuery = z.infer<typeof slotQuerySchema>

export function parseSlotQuery(input: {
  professionalId: string
  date?: string
  visitMode?: string
}): SlotQuery {
  return slotQuerySchema.parse(input)
}
