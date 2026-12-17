import { z } from "zod"

export const patientProfileUpdateSchema = z.object({
  displayName: z
    .string()
    .trim()
    .min(1, "Enter your name.")
    .max(150, "Use 150 characters or fewer."),
  birthDate: z.union([z.iso.date(), z.null()]),
  administrativeGender: z
    .enum(["female", "male", "other", "unknown"])
    .nullable(),
})

export type PatientProfileUpdate = z.infer<typeof patientProfileUpdateSchema>
