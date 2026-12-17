import { z } from "zod"

const profession = z.enum(["physician", "nurse", "pharmacist", "dentist", "lab_specialist", "allied_health"])
const organizationType = z.enum(["hospital", "clinic", "diagnostic_center", "pharmacy", "telehealth"])

export function parseProfession(input: string) {
  return profession.safeParse(input)
}

export function parseOrganizationType(input: string) {
  return organizationType.safeParse(input)
}
