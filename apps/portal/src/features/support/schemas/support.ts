import { z } from "zod"

export const supportTicketCreateSchema = z.object({
  category: z.enum(["general", "billing", "technical", "clinical", "complaint"]),
  subject: z
    .string()
    .trim()
    .min(1, "Give your request a subject.")
    .max(200, "Use 200 characters or fewer."),
  body: z
    .string()
    .trim()
    .min(1, "Tell us what happened.")
    .max(5000, "Use 5000 characters or fewer."),
})

export type SupportTicketCreate = z.infer<typeof supportTicketCreateSchema>

export const supportReplySchema = z.object({
  body: z
    .string()
    .trim()
    .min(1, "Write a message before sending.")
    .max(5000, "Use 5000 characters or fewer."),
})

export type SupportReply = z.infer<typeof supportReplySchema>
