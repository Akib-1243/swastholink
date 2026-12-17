import type { ProfessionCode } from "@swastholink/contracts"

export const DISCOVERY_PER_PAGE = 20

export const professionLabels = {
  physician: "Doctor",
  nurse: "Nurse",
  pharmacist: "Pharmacist",
  dentist: "Dentist",
  lab_specialist: "Laboratory specialist",
  allied_health: "Allied health professional",
} as const satisfies Readonly<Record<ProfessionCode, string>>

export function parseSearchTerm(
  raw: string | string[] | undefined
): string | undefined {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value) {
    return undefined
  }
  const trimmed = value.trim()
  // Only a plain word is sent to the server, never a query expression.
  return /^[a-zA-Z0-9 .'-]{1,60}$/.test(trimmed) ? trimmed : undefined
}

export function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}
