import { describe, expect, it } from "vitest"
import { parseDirectoryQuery } from "@/features/public-directory/schemas/directory-filters"
import {
  directoryHref,
  isOrganizationType,
  isProfession,
  professionLabel,
} from "@/features/public-directory/utils/directory-options"

describe("directory address", () => {
  it("keeps valid filters and trims the search text", () => {
    expect(
      parseDirectoryQuery({
        q: "  cardio  ",
        sort: "-name",
        page: "3",
        specialty: "cardiology",
        district: " Dhaka ",
        profession: "nurse",
      })
    ).toEqual({
      q: "cardio",
      sort: "-name",
      page: 3,
      view: "grid",
      specialty: "cardiology",
      district: "Dhaka",
      profession: "nurse",
      organizationType: undefined,
    })
  })

  it("uses only filters and sort values accepted by the public list APIs", () => {
    const query = parseDirectoryQuery({
      view: "list",
      available: "today",
      sort: "soonest",
    })
    expect(query).toMatchObject({
      view: "list",
      sort: "soonest",
      available: "today",
    })
    expect(
      parseDirectoryQuery({ sort: "nearest", lat: "23.7806", lng: "90.4074" })
    ).toMatchObject({
      sort: "nearest",
      lat: "23.7806",
      lng: "90.4074",
    })
    expect(
      parseDirectoryQuery({
        view: "table",
        available: "month",
        sort: "rating",
        lat: "91",
      })
    ).toMatchObject({
      view: "grid",
      sort: "name",
      available: undefined,
      lat: undefined,
    })
    expect(
      directoryHref("/professionals", { view: "grid", specialty: "cardiology" })
    ).toBe("/professionals?specialty=cardiology")
  })

  it("falls back to defaults for bad or repeated values", () => {
    const query = parseDirectoryQuery({
      q: ["a", "b"],
      sort: "rating",
      page: "-1",
      specialty: "<script>",
      organizationType: "bank",
    })
    expect(query).toMatchObject({
      q: undefined,
      sort: "name",
      page: 1,
      specialty: undefined,
      organizationType: undefined,
    })
    expect(parseDirectoryQuery({ page: "0" }).page).toBe(1)
    expect(parseDirectoryQuery({ q: "x".repeat(300) }).q).toHaveLength(100)
  })

  it("builds list addresses without defaults or empty values", () => {
    expect(
      directoryHref("/tests", {
        q: "blood",
        sort: "name",
        page: 1,
        district: "",
      })
    ).toBe("/tests?q=blood")
    expect(directoryHref("/tests", { sort: "-name", page: 2 })).toBe(
      "/tests?sort=-name&page=2"
    )
    expect(directoryHref("/tests", {})).toBe("/tests")
  })

  it("knows the fixed professions and organization types", () => {
    expect(isProfession("lab_specialist")).toBe(true)
    expect(isProfession("surgeon")).toBe(false)
    expect(isOrganizationType("diagnostic_center")).toBe(true)
    expect(professionLabel("allied_health")).toBe("Allied health professional")
  })
})
