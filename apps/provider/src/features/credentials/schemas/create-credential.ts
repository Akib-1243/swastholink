import { z } from "zod"

export const credentialTypes = [
  "medical_license",
  "nursing_license",
  "pharmacy_license",
  "specialty_board",
] as const

export const createCredentialSchema = z.object({
  issuer: z.string().trim().min(1, "Enter the issuing body.").max(150),
  credentialType: z.enum(credentialTypes),
  identifier: z
    .string()
    .trim()
    .min(1, "Enter the credential identifier.")
    .max(120),
  expiresOn: z.string().optional(),
})
