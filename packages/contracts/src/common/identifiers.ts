export type AccountId = string
export type UserId = string
export type OrganizationId = string
export type WorkspaceId = string
export type PatientId = string
export type ProfessionalId = string
export type RequestId = string
export type EntityId = string

const SAFE_ID_PATTERN = /^[A-Za-z0-9][A-Za-z0-9_-]{0,127}$/

export function isValidIdentifier(value: unknown): value is string {
  return typeof value === "string" && SAFE_ID_PATTERN.test(value)
}

export function assertIdentifier(value: unknown, label = "identifier"): string {
  if (!isValidIdentifier(value)) {
    throw new Error(`Invalid ${label}`)
  }
  return value
}
