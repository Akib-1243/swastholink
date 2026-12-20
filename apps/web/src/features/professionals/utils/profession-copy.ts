import type { ProfessionCode } from "@swastholink/contracts"

/** One line under each profession on the professionals page. */
export const professionDescriptions: Readonly<Record<ProfessionCode, string>> =
  {
    physician: "General physicians and specialists",
    dentist: "Check-ups, fillings, braces",
    nurse: "Home care, dressing, injections",
    pharmacist: "Medicines and advice on how to take them",
    lab_specialist: "Samples, tests and reports",
    allied_health: "Physiotherapy, nutrition, therapy and more",
  }

export const verificationNote = {
  title: "How we check professionals",
  description:
    "We check each registration (such as BMDC for doctors) and their documents before they appear here. Look for the verified badge.",
}
