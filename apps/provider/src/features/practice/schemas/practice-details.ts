import { z } from "zod"

const optionalText = (max: number, message: string) =>
  z
    .string()
    .trim()
    .max(max, message)
    .transform((value) => (value === "" ? null : value))

/** The public details a professional adds to their own profile. Laravel checks them again. */
export const professionalDetailsSchema = z.object({
  bio: optionalText(2000, "Keep the bio to 2,000 characters."),
  qualificationsSummary: optionalText(
    500,
    "Keep qualifications to 500 characters."
  ),
  practiceSinceYear: z
    .string()
    .trim()
    .transform((value, context) => {
      if (value === "") return null
      const year = Number(value)
      if (
        !Number.isInteger(year) ||
        year < 1950 ||
        year > new Date().getFullYear()
      ) {
        context.addIssue({
          code: "custom",
          message: "Enter a year from 1950 to this year.",
        })
        return z.NEVER
      }
      return year
    }),
  publicGender: z
    .enum(["", "female", "male", "other"])
    .transform((value) => (value === "" ? null : value)),
  languages: z
    .array(z.string().regex(/^[a-z]{2,3}$/))
    .max(10, "Choose at most 10 languages.")
    .transform((codes) => [...new Set(codes)]),
  registrationPublic: z.boolean(),
})

export const organizationDetailsSchema = z.object({
  summary: optionalText(500, "Keep the summary to 500 characters."),
  ambulanceAvailable: z.boolean(),
})
