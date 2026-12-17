import { z } from "zod"

export const messageReplySchema = z.object({
  body: z
    .string()
    .trim()
    .min(1, "Write a message before sending.")
    .max(5000, "Use 5000 characters or fewer."),
})

export type MessageReply = z.infer<typeof messageReplySchema>

export const messageThreadCreateSchema = z.object({
  subject: z
    .string()
    .trim()
    .min(1, "Give the conversation a subject.")
    .max(200, "Use 200 characters or fewer."),
  body: z
    .string()
    .trim()
    .min(1, "Write a message before sending.")
    .max(5000, "Use 5000 characters or fewer."),
})

export type MessageThreadCreate = z.infer<typeof messageThreadCreateSchema>
