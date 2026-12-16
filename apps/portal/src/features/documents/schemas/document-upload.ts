import {
  DOCUMENT_UPLOAD_CONTENT_TYPES,
  DOCUMENT_UPLOAD_MAX_BYTES,
} from "@swastholink/contracts"
import { z } from "zod"

export const documentUploadSchema = z.object({
  title: z.string().trim().min(1, "Enter a title.").max(255),
  file: z
    .instanceof(File, { message: "Choose a file." })
    .refine((file) => file.size > 0, "Choose a file that is not empty.")
    .refine(
      (file) => file.size <= DOCUMENT_UPLOAD_MAX_BYTES,
      "Choose a file up to 10 MiB."
    )
    .refine(
      (file) =>
        !file.type ||
        DOCUMENT_UPLOAD_CONTENT_TYPES.some((type) => type === file.type),
      "Choose a PDF, PNG or JPEG."
    ),
})
