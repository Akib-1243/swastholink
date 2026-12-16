import type { PatientDocument } from "@swastholink/contracts"

export const documentTypeNames = {
  "application/pdf": "PDF",
  "image/png": "PNG",
  "image/jpeg": "JPEG",
}

const uploadDateFormat = new Intl.DateTimeFormat("en", {
  dateStyle: "medium",
  timeZone: "UTC",
})

export function documentDate(document: PatientDocument): string {
  return uploadDateFormat.format(new Date(document.created_at))
}

export const documentScanMessages = {
  pending: "Waiting for a safety check",
  clean: "Passed safety check",
  infected: "Refused by safety check",
  failed: "Safety check could not finish",
}
