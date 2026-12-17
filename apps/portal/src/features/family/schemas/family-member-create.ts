import { z } from "zod"

export const familyMemberCreateSchema = z.object({
  displayName: z
    .string()
    .trim()
    .min(1, "Enter their name.")
    .max(120, "Use 120 characters or fewer."),
  relationshipType: z.enum([
    "spouse",
    "parent",
    "child",
    "sibling",
    "guardian",
    "caregiver",
    "other",
  ]),
  phone: z
    .string()
    .trim()
    .max(32, "Use 32 characters or fewer.")
    .optional()
    .or(z.literal("")),
  email: z
    .string()
    .trim()
    .email("Enter a valid email address.")
    .max(255)
    .optional()
    .or(z.literal("")),
  isEmergencyContact: z.boolean(),
  isEmergencyPrimary: z.boolean(),
  notes: z
    .string()
    .trim()
    .max(1000, "Use 1000 characters or fewer.")
    .optional()
    .or(z.literal("")),
})

export type FamilyMemberCreate = z.infer<typeof familyMemberCreateSchema>
