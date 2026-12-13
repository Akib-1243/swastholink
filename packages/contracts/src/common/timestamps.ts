export type IsoTimestamp = string

export interface TimestampFields {
  readonly createdAt: IsoTimestamp
  readonly updatedAt: IsoTimestamp
}

export function isValidIsoTimestamp(value: unknown): value is IsoTimestamp {
  if (typeof value !== "string" || value.trim().length === 0) {
    return false
  }
  return !Number.isNaN(Date.parse(value))
}
