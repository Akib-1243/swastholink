import { describe, expect, it } from "vitest"
import { parseDirectoryQuery } from "@/features/public-directory/schemas/directory-filters"
import { directoryHref, isOrganizationType, isProfession, professionLabel } from "@/features/public-directory/utils/directory-options"

describe("directory address", () => {
  it("keeps valid filters and trims the search text", () => {
    expect(
      parseDirectoryQuery({ q: "  cardio  ", sort: "-name", page: "3", specialty: "cardiology", district: " Dhaka ", profession: "nurse" })
    ).toEqual({ q: "cardio", sort: "-name", page: 3, view: "grid", specialty: "cardiology", district: "Dhaka", profession: "nurse", organizationType: undefined, available: undefined })
  })

  it("reads the view, the free-time filter and the soonest sort", () => {
    expect(parseDirectoryQuery({ view: "list", available: "today", sort: "soonest" })).toMatchObject({ view: "list", available: "today", sort: "soonest" })
    expect(parseDirectoryQuery({ view: "table", available: "month" })).toMatchObject({ view: "grid", available: undefined })
    expect(directoryHref("/professionals", { view: "grid", available: "week" })).toBe("/professionals?available=week")
  })

  it("falls back to defaults for bad or repeated values", () => {
    const query = parseDirectoryQuery({ q: ["a", "b"], sort: "rating", page: "-1", specialty: "<script>", organizationType: "bank" })
    expect(query).toMatchObject({ q: undefined, sort: "name", page: 1, specialty: undefined, organizationType: undefined })
    expect(parseDirectoryQuery({ page: "0" }).page).toBe(1)
    expect(parseDirectoryQuery({ q: "x".repeat(300) }).q).toHaveLength(100)
  })

  it("builds list addresses without defaults or empty values", () => {
    expect(directoryHref("/tests", { q: "blood", sort: "name", page: 1, district: "" })).toBe("/tests?q=blood")
    expect(directoryHref("/tests", { sort: "-name", page: 2 })).toBe("/tests?sort=-name&page=2")
    expect(directoryHref("/tests", {})).toBe("/tests")
  })

  it("knows the fixed professions and organization types", () => {
    expect(isProfession("lab_specialist")).toBe(true)
    expect(isProfession("surgeon")).toBe(false)
    expect(isOrganizationType("diagnostic_center")).toBe(true)
    expect(professionLabel("allied_health")).toBe("Allied health professional")
  })
})
