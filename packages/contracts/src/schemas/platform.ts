import { z } from "zod"

export const loginInputSchema = z.object({
  email: z.string().trim().email().max(254),
  password: z.string().min(1).max(72),
})

export const registerInputSchema = z
  .object({
    name: z.string().trim().min(1).max(150),
    email: z.string().trim().email().max(254),
    password: z
      .string()
      .min(15)
      .refine(
        (value) => new TextEncoder().encode(value).length <= 72,
        "Use at most 72 bytes."
      ),
    password_confirmation: z
      .string()
      .min(15)
      .refine(
        (value) => new TextEncoder().encode(value).length <= 72,
        "Use at most 72 bytes."
      ),
  })
  .refine((data) => data.password === data.password_confirmation, {
    path: ["password_confirmation"],
    message: "Password confirmation does not match.",
  })

export const updateProfileInputSchema = z.object({
  name: z.string().trim().min(1).max(150),
})

export const changePasswordInputSchema = z
  .object({
    current_password: z.string().min(1).max(72),
    password: z
      .string()
      .min(15)
      .refine(
        (value) => new TextEncoder().encode(value).length <= 72,
        "Use at most 72 bytes."
      ),
    password_confirmation: z
      .string()
      .min(15)
      .refine(
        (value) => new TextEncoder().encode(value).length <= 72,
        "Use at most 72 bytes."
      ),
  })
  .refine((data) => data.password === data.password_confirmation, {
    path: ["password_confirmation"],
    message: "Password confirmation does not match.",
  })

export const enrollPatientInputSchema = z.object({
  displayName: z.string().trim().min(1).max(150),
  birthDate: z.string().nullable().optional(),
  administrativeGender: z
    .enum(["female", "male", "other", "unknown"])
    .nullable()
    .optional(),
})

export const enrollProfessionalInputSchema = z.object({
  publicName: z.string().trim().min(1).max(150),
  professionCode: z.enum([
    "physician",
    "nurse",
    "pharmacist",
    "dentist",
    "lab_specialist",
    "allied_health",
  ]),
  credential: z.object({
    issuer: z.string().trim().min(1).max(150),
    credentialType: z.enum([
      "medical_license",
      "nursing_license",
      "pharmacy_license",
      "specialty_board",
    ]),
    identifier: z.string().trim().min(1).max(120),
  }),
})

export const enrollOrganizationInputSchema = z.object({
  name: z.string().trim().min(1).max(150),
  slug: z
    .string()
    .trim()
    .min(1)
    .max(120)
    .regex(/^[a-z0-9]+(?:-[a-z0-9]+)*$/),
  organizationType: z.enum([
    "hospital",
    "clinic",
    "diagnostic_center",
    "pharmacy",
    "telehealth",
  ]),
  facility: z
    .object({
      name: z.string().trim().min(1).max(150),
      city: z.string().trim().max(100).nullable().optional(),
    })
    .optional(),
})

export const updateOrganizationInputSchema = z.object({
  name: z.string().trim().min(1).max(150),
})

export const updateWorkspaceInputSchema = z.object({
  name: z.string().trim().min(1).max(150),
})

export const createMembershipInputSchema = z.object({
  workspaceId: z.string().trim().uuid(),
  userId: z.coerce.number().int().positive(),
  roleCode: z.string().trim().min(1).max(64),
})

export const revokeMembershipInputSchema = z.object({
  reasonCode: z.string().trim().min(1).max(64),
})
