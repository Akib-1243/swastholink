import { z } from "zod"

export const saveWorkspaceProviderProfileSchema = z.object({
  publicName: z
    .string()
    .trim()
    .min(1, "Enter a public practice name.")
    .max(150),
  summary: z.string().trim().max(2000, "Use at most 2,000 characters."),
})
