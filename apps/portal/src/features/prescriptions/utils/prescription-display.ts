import { PRESCRIPTIONS_PER_PAGE } from "../types/prescription"

export { PRESCRIPTIONS_PER_PAGE }

export function prescriptionStatusLabel(cancelled: boolean): string {
  return cancelled ? "Cancelled" : "Active"
}

/** The clinician who wrote it, or null when the record names nobody. */
export function prescriptionAuthor(
  prescription: { readonly record: { readonly author: { readonly name: string } | null } }
): string | null {
  return prescription.record.author?.name ?? null
}

/** The day the prescription applies to, in the patient's own timezone. */
export function prescriptionDate(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: "Asia/Dhaka",
  }).format(date)
}
