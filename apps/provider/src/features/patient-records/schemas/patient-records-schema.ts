import { z } from "zod"
import type { FormField, FormValues } from "@/components/shared/entry-form"

export type PatientRecordsCreateResult =
  | { readonly ok: true; readonly values: FormValues }
  | { readonly ok: false; readonly message: string }

/**
 * Validates the create form of a patient records board before anything is sent.
 * Required fields must be filled; the server still checks every rule it owns.
 */
export function validatePatientRecordsCreate(
  fields: readonly FormField[],
  values: FormValues
): PatientRecordsCreateResult {
  const shape: Record<string, z.ZodTypeAny> = {}
  for (const field of fields) {
    const rule = z
      .string()
      .trim()
      .max(field.maxLength ?? 500, `${field.label} is too long.`)
    shape[field.name] = field.required
      ? rule.min(1, `${field.label} is required.`)
      : rule.optional()
  }
  const result = z.object(shape).safeParse(values)
  if (!result.success) {
    return {
      ok: false,
      message:
        result.error.issues[0]?.message ?? "Check the form and try again.",
    }
  }
  const parsed = Object.fromEntries(
    Object.entries(result.data).filter(
      ([, value]) => typeof value === "string" && value !== ""
    )
  ) as FormValues
  return { ok: true, values: parsed }
}
