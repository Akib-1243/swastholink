import { z } from "zod"

const wholeNumber = (label: string, max: number) =>
  z
    .string()
    .trim()
    .transform((value, context) => {
      if (value === "") return null
      const number = Number(value)
      if (!Number.isInteger(number) || number < 0 || number > max) {
        context.addIssue({
          code: "custom",
          message: `${label} must be a whole number up to ${max.toLocaleString("en-IN")}.`,
        })
        return z.NEVER
      }
      return number
    })

/** A new package as the form holds it; prices are whole taka. Laravel checks it all again. */
export const packageFormSchema = z
  .object({
    name: z.string().trim().min(3, "Give the package a name.").max(150),
    summary: z
      .string()
      .trim()
      .max(300)
      .transform((value) => value || null),
    price: wholeNumber("The price", 9_999_999),
    compareAt: wholeNumber("The usual price", 9_999_999),
    genderRule: z.enum(["any", "female", "male"]),
    ageMinYears: wholeNumber("The lowest age", 120),
    ageMaxYears: wholeNumber("The highest age", 120),
    validityDays: wholeNumber("Validity", 3650),
    homeCollection: z.boolean(),
    items: z
      .array(
        z.object({
          kind: z.enum(["test", "service"]),
          id: z.string().uuid(),
          name: z.string(),
        })
      )
      .min(1, "Add at least one test or service.")
      .max(30, "A package holds at most 30 items."),
  })
  .refine(
    (form) =>
      form.ageMinYears === null ||
      form.ageMaxYears === null ||
      form.ageMaxYears >= form.ageMinYears,
    {
      message: "The highest age must not be below the lowest age.",
    }
  )
  .refine(
    (form) =>
      form.compareAt === null ||
      form.price === null ||
      form.compareAt > form.price,
    {
      message: "The usual price must be higher than the package price.",
    }
  )
