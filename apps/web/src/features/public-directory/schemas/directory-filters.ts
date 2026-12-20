import { z } from "zod"
import type { DirectoryQuery } from "../types/directory-query"

const profession = z.enum([
  "physician",
  "nurse",
  "pharmacist",
  "dentist",
  "lab_specialist",
  "allied_health",
])
const organizationType = z.enum([
  "hospital",
  "clinic",
  "diagnostic_center",
  "pharmacy",
  "telehealth",
])

export function parseProfession(input: string) {
  return profession.safeParse(input)
}

export function parseOrganizationType(input: string) {
  return organizationType.safeParse(input)
}

/** A repeated query value counts as missing; Next gives arrays for `?q=a&q=b`. */
const single = z.preprocess(
  (value) => (typeof value === "string" ? value : undefined),
  z.string().optional()
)

const text = (max: number) =>
  single.transform((value) => {
    const trimmed = value?.trim().slice(0, max)
    return trimmed ? trimmed : undefined
  })

const mode = z.enum(["in_person", "video", "home"])

/** A yes-only filter: "1" (or "true") keeps it, anything else drops it. */
const flag = single.transform((value) =>
  value === "1" || value === "true" ? ("1" as const) : undefined
)

/** A latitude or longitude with at most six decimals, within its range. */
const coordinate = (limit: number) =>
  single.transform((value) => {
    if (!value || !/^-?\d{1,3}(\.\d{1,6})?$/.test(value)) return undefined
    return Math.abs(Number(value)) <= limit ? value : undefined
  })

/** Filters of a directory list as they stand in its address. Bad values fall back to defaults. */
export const directoryQuerySchema = z.object({
  q: text(100),
  sort: single.transform((value) =>
    value === "-name" || value === "soonest" || value === "nearest"
      ? value
      : ("name" as const)
  ),
  view: single.transform((value) =>
    value === "list" ? "list" : ("grid" as const)
  ),
  page: single.transform((value) => {
    const page = value && /^\d{1,6}$/.test(value) ? Number(value) : 1
    return page > 0 ? page : 1
  }),
  profession: single.transform((value) => profession.safeParse(value).data),
  organizationType: single.transform(
    (value) => organizationType.safeParse(value).data
  ),
  specialty: text(120).transform((value) =>
    value && /^[a-z0-9-]+$/.test(value) ? value : undefined
  ),
  district: text(80),
  available: single.transform((value) =>
    value === "today" || value === "week" ? value : undefined
  ),
  visitMode: single.transform((value) => mode.safeParse(value).data),
  gender: single.transform((value) =>
    value === "female" || value === "male" ? value : undefined
  ),
  feeMax: single.transform((value) =>
    value && /^\d{1,7}$/.test(value) ? value : undefined
  ),
  emergency: flag,
  openNow: flag,
  kind: single.transform(
    (value) =>
      z.enum(["blood", "urine", "stool", "saliva", "imaging"]).safeParse(value)
        .data
  ),
  homeCollection: flag,
  delivery: single.transform((value) => mode.safeParse(value).data),
  age: single.transform((value) =>
    value && /^\d{1,3}$/.test(value) && Number(value) <= 120 ? value : undefined
  ),
  lat: coordinate(90),
  lng: coordinate(180),
})

export function parseDirectoryQuery(
  input: Readonly<Record<string, unknown>>
): DirectoryQuery {
  return directoryQuerySchema.parse(input)
}
