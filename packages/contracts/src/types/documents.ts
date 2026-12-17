import { z } from "zod"

export const DOCUMENT_UPLOAD_MAX_BYTES = 10 * 1024 * 1024
export const DOCUMENT_UPLOAD_CONTENT_TYPES = [
  "application/pdf",
  "image/png",
  "image/jpeg",
] as const

export const documentUploadReceiptSchema = z.object({
  id: z.uuid(),
  scan_status: z.enum(["pending", "clean", "infected", "failed"]),
})

export type DocumentUploadReceipt = z.infer<typeof documentUploadReceiptSchema>

export const documentSchema = documentUploadReceiptSchema.extend({
  title: z.string(),
  content_type: z.enum(DOCUMENT_UPLOAD_CONTENT_TYPES),
  size_bytes: z.number().int().positive(),
  created_at: z.iso.datetime({ offset: true }),
  status: z.enum(["active", "archived"]),
  version: z.number().int().positive(),
})

export const documentListSchema = z.object({
  items: z.array(documentSchema),
  page: z.number().int().positive(),
  last_page: z.number().int().positive(),
})

export type PatientDocument = z.infer<typeof documentSchema>

export const documentExtractionSchema = z.object({
  id: z.uuid(),
  document_id: z.uuid(),
  suggestion: z.string().nullable(),
  review_status: z.enum(["waiting", "approved", "rejected"]),
  version: z.number().int().positive(),
})

export type DocumentExtraction = z.infer<typeof documentExtractionSchema>

export const approvedTaskSchema = z.object({
  id: z.uuid(),
  document_id: z.uuid(),
  title: z.string(),
  model_key: z.string(),
  status: z.literal("completed"),
  review_status: z.literal("approved"),
  expires_at: z.string(),
  output_id: z.uuid(),
})
export const approvedTasksSchema = z.object({
  items: z.array(approvedTaskSchema),
  more: z.boolean(),
})

export interface DocumentFilters {
  content_type?: (typeof DOCUMENT_UPLOAD_CONTENT_TYPES)[number]
  status?: PatientDocument["status"]
  from?: string
  to?: string
  page?: number
}
