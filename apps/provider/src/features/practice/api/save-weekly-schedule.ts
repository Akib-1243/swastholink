import { apiClient } from "@/lib/api/client"
import { weekdays, type WeeklyHours } from "@/lib/utils/weekly-hours"
import type { SchedulePlan } from "../schemas/schedule-plan"

const weekdayNumbers = [1, 2, 3, 4, 5, 6, 0] as const

export async function saveWeeklySchedule(input: {
  readonly workspaceId: string
  readonly plan: SchedulePlan | null
  readonly hours: WeeklyHours
  readonly slotMinutes: number
  readonly validFrom: string
}) {
  const existingWeekdays = new Set(
    (input.plan?.rules ?? [])
      .filter(
        (rule) => rule.validUntil === null || rule.validUntil >= input.validFrom
      )
      .map((rule) => rule.weekday)
  )
  const rules = weekdays.flatMap((day, index) => {
    const weekday = weekdayNumbers[index]
    const hours = input.hours[day]
    if (weekday === undefined || !hours.open || existingWeekdays.has(weekday)) {
      return []
    }
    return [{ weekday, startsAt: hours.start, endsAt: hours.end }]
  })

  if (rules.length === 0) {
    throw new Error("Choose at least one open day without a saved weekly rule.")
  }

  let planId = input.plan?.id
  if (!planId) {
    const created = await apiClient.careDelivery.slots.createPlan<{
      id: string
    }>(
      {
        visitMode: "in_person",
        slotMinutes: input.slotMinutes,
        timezone: "Asia/Dhaka",
      },
      { query: { workspaceId: input.workspaceId } }
    )
    planId = created.id
  }

  let saved = 0
  for (const rule of rules) {
    try {
      await apiClient.careDelivery.slots.addRule<{ id: string }>(
        planId,
        {
          ...rule,
          validFrom: input.validFrom,
          capacity: 1,
        },
        { query: { workspaceId: input.workspaceId } }
      )
      saved += 1
    } catch (error) {
      if (saved > 0) {
        throw new Error(
          `Saved ${saved} weekly rule${saved === 1 ? "" : "s"}; the remaining rules failed. Refresh to see saved hours.`,
          { cause: error }
        )
      }
      throw error
    }
  }
  return saved
}
