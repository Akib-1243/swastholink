import { z } from "zod"

const text = (max: number) =>
  z
    .string()
    .trim()
    .max(max, `Use at most ${max.toLocaleString("en")} characters.`)
    .transform((value) => value || null)

const iconKey = z
  .string()
  .trim()
  .transform((value) => value || null)
  .refine(
    (value) => value === null || /^[a-z0-9]+(-[a-z0-9]+)*$/.test(value),
    "Icon names use lower-case words joined by dashes."
  )
  .refine(
    (value) => value === null || value.length <= 40,
    "Icon names are at most 40 characters."
  )

export const specialtyDetailsSchema = z.object({
  description: text(2000),
  iconKey,
  commonProblems: z
    .string()
    .transform((value) =>
      value
        .split("\n")
        .map((line) => line.trim())
        .filter(Boolean)
    )
    .refine((list) => list.length <= 20, "List at most 20 problems.")
    .refine(
      (list) => list.every((item) => item.length <= 80),
      "Keep each problem to 80 characters."
    ),
  position: z
    .string()
    .trim()
    .transform((value, context) => {
      if (value === "") return null
      const number = Number(value)
      if (!Number.isInteger(number) || number < 0 || number > 999) {
        context.addIssue({
          code: "custom",
          message: "Order is a whole number from 0 to 999.",
        })
        return z.NEVER
      }
      return number
    }),
  parentId: z
    .string()
    .transform((value) => value || null)
    .refine(
      (value) => value === null || z.string().uuid().safeParse(value).success,
      "Choose a parent from the list."
    ),
})

export const testDetailsSchema = z.object({
  specimenType: text(80),
  loincCode: z
    .string()
    .trim()
    .transform((value) => value || null)
    .refine(
      (value) => value === null || /^\d{1,7}-\d$/.test(value),
      "A LOINC code looks like 2345-7."
    ),
  isImaging: z.boolean(),
  preparation: text(2000),
})

export const serviceDetailsSchema = z.object({
  description: text(2000),
  iconKey,
})
