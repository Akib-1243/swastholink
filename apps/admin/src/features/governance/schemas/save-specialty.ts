import { z } from "zod"

export const saveSpecialtySchema = z.object({
  code: z.string().trim().min(1, "Enter a specialty code.").max(100),
  name: z.string().trim().min(1, "Enter a specialty name.").max(150),
  slug: z.string().trim().max(150),
  status: z.enum(["active", "inactive"]),
})
