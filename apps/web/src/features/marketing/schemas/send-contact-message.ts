import { z } from "zod"

export const contactTopics = [
  "general",
  "partner",
  "press",
  "career",
  "other",
] as const

/** The same limits Laravel's StoreContactMessageRequest applies. */
export const sendContactMessageSchema = z.object({
  name: z
    .string()
    .trim()
    .min(1, "Enter your name.")
    .max(150, "Use 150 characters or fewer."),
  email: z
    .string()
    .trim()
    .min(1, "Enter your email address.")
    .max(254, "Use 254 characters or fewer.")
    .pipe(z.email("Enter a valid email address.")),
  topic: z.enum(contactTopics, { message: "Choose a topic." }),
  body: z
    .string()
    .trim()
    .min(1, "Write your message.")
    .max(4000, "Use 4,000 characters or fewer."),
})

export type SendContactMessageInput = z.infer<typeof sendContactMessageSchema>
