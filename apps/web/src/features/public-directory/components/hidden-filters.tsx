import { Input } from "@swastholink/ui/components/input"
import type { DirectoryQuery } from "../types/directory-query"

const kept = [
  "q",
  "sort",
  "view",
  "profession",
  "organizationType",
  "specialty",
  "district",
  "available",
  "visitMode",
  "gender",
  "feeMax",
  "emergency",
  "openNow",
  "kind",
  "homeCollection",
  "delivery",
  "age",
  "lat",
  "lng",
] as const

/**
 * Carries the current filters through a form that changes only some of them,
 * so searching does not drop the chosen specialty and so on. Defaults are left out.
 */
export function HiddenFilters({
  query,
  omit = [],
}: {
  readonly query: DirectoryQuery
  readonly omit?: readonly string[]
}) {
  return (
    <>
      {kept
        .filter((name) => !omit.includes(name))
        .map((name) => {
          const value = query[name]
          if (
            value === undefined ||
            (name === "sort" && value === "name") ||
            (name === "view" && value === "grid")
          ) {
            return null
          }
          return (
            <Input key={name} type="hidden" name={name} value={String(value)} />
          )
        })}
    </>
  )
}
