import type { Audience } from "../types/content"

export const audienceLabels: Readonly<Record<Audience | "general", string>> = {
  general: "General",
  patients: "Patients and families",
  providers: "Professionals and providers",
  organizations: "Organizations",
}
