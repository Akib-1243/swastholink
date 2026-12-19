import { z } from "zod"

export const schedulePlanSchema = z.object({
  id: z.string().min(1),
  version: z.number(),
  visitMode: z.enum(["in_person", "video", "home"]),
  slotMinutes: z.number(),
  timezone: z.string(),
  status: z.string(),
  rules: z.array(
    z.object({
      id: z.string(),
      weekday: z.number().int().min(0).max(6),
      startsAt: z.string(),
      endsAt: z.string(),
      capacity: z.number(),
      validFrom: z.string(),
      validUntil: z.string().nullable(),
    })
  ),
  exceptions: z.array(
    z.object({
      id: z.string(),
      startsAt: z.string(),
      endsAt: z.string(),
      type: z.enum(["closed", "extra_time"]),
      reasonCode: z.string().nullable(),
    })
  ),
})

export const schedulePlansResponseSchema = z.object({
  data: z.array(schedulePlanSchema),
})

export type SchedulePlan = z.infer<typeof schedulePlanSchema>

export const saveWeeklyScheduleSchema = z.object({
  slotMinutes: z.number().int().min(5).max(480),
  validFrom: z.iso.date(),
})

export const generateScheduleSlotsSchema = z
  .object({
    from: z.iso.date(),
    to: z.iso.date(),
  })
  .refine(
    ({ from, to }) => {
      const start = Date.parse(`${from}T00:00:00Z`)
      const end = Date.parse(`${to}T00:00:00Z`)
      return end >= start && end - start <= 90 * 24 * 60 * 60 * 1000
    },
    { message: "Choose an end date within 90 days of the start date." }
  )
