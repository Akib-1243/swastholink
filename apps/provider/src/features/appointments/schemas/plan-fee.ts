import { z } from "zod"

/** A follow-up or report-review fee in whole taka; Laravel stores paisa. */
export const planFeeSchema = z.object({
  visitType: z.enum(["follow_up", "report_review"]),
  amount: z
    .string()
    .trim()
    .regex(/^\d{1,6}$/, "Enter the fee in whole taka, up to 999,999.")
    .transform((value) => Number(value) * 100),
  validDays: z
    .string()
    .trim()
    .transform((value, context) => {
      if (value === "") return null
      const days = Number(value)
      if (!Number.isInteger(days) || days < 1 || days > 365) {
        context.addIssue({
          code: "custom",
          message: "A follow-up stays valid for 1 to 365 days.",
        })
        return z.NEVER
      }
      return days
    }),
})

export const ruleEndSchema = z.object({
  ruleId: z.string().uuid("Choose the weekly hours to stop."),
  from: z
    .string()
    .regex(/^\d{4}-\d{2}-\d{2}$/, "Choose the first day without these hours."),
})
