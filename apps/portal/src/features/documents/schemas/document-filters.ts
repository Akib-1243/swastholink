import { DOCUMENT_UPLOAD_CONTENT_TYPES } from "@swastholink/contracts"
import { z } from "zod"

export const documentFiltersSchema = z
  .object({
    content_type: z.union([
      z.literal(""),
      z.enum(DOCUMENT_UPLOAD_CONTENT_TYPES),
    ]),
    status: z.enum(["active", "archived"]),
    from: z.union([z.literal(""), z.iso.date()]),
    to: z.union([z.literal(""), z.iso.date()]),
  })
  .refine(({ from, to }) => !from || !to || from <= to, {
    message: "The end date must be on or after the start date.",
  })
