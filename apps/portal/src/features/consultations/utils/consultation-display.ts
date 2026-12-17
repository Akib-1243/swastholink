export const CONSULTATIONS_PER_PAGE = 20

export const consultationModalityLabels = {
  in_person: "In person",
  video: "Video call",
  phone: "Phone call",
  home: "Home visit",
  home_visit: "Home visit",
} as const satisfies Readonly<Record<string, string>>

/** The way the consultation happens, in the patient's own words. */
export function consultationModalityLabel(modality: string): string {
  return (
    consultationModalityLabels[
      modality as keyof typeof consultationModalityLabels
    ] ?? modality
  )
}

/** When the consultation starts, in the patient's own timezone. */
export function consultationTime(value: string): string {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(date)
}
