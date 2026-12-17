export const EMERGENCY_CONTACTS_PER_PAGE = 20

/** The blood group a patient may record, when they know it. */
export const bloodGroups = [
  "A+",
  "A-",
  "B+",
  "B-",
  "AB+",
  "AB-",
  "O+",
  "O-",
  "unknown",
] as const

export function bloodGroupLabel(value: string): string {
  return value === "unknown" ? "Not known" : value
}
