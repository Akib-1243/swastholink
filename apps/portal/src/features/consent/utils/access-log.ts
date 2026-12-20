import type { AccessLogRow } from "../types/access-log"

export function fieldOf(row: AccessLogRow, ...keys: string[]): string {
  for (const key of keys) {
    const value = row[key]
    if (typeof value === "string" && value.trim().length > 0) return value
    if (typeof value === "number" || typeof value === "boolean")
      return String(value)
  }
  return ""
}

export function formatAccessTime(value: string): string {
  if (value.length === 0) return "Time not recorded"
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  return date.toLocaleString("en-GB", {
    timeZone: "Asia/Dhaka",
    dateStyle: "medium",
    timeStyle: "short",
  })
}

export function accessLogErrorReason(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) return error.message
  return "Your access history could not be loaded."
}
