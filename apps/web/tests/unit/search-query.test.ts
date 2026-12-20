import type { DiscoveryItem } from "@swastholink/contracts"
import { describe, expect, it } from "vitest"
import { parseSearchQuery } from "@/features/search/schemas/search-query"
import {
  resultHref,
  searchHref,
} from "@/features/search/utils/search-categories"

const item = (overrides: Partial<DiscoveryItem>): DiscoveryItem => ({
  id: "1",
  category: "services",
  type: null,
  slug: "x-ray",
  title: "X-ray",
  description: null,
  ...overrides,
})

describe("search", () => {
  it("accepts only known categories and sorts", () => {
    expect(
      parseSearchQuery({
        q: " lab ",
        category: "tests",
        sort: "-name",
        page: "2",
      })
    ).toEqual({ q: "lab", category: "tests", sort: "-name", page: 2 })
    expect(parseSearchQuery({ category: "doctors", sort: "price" })).toEqual({
      q: undefined,
      category: undefined,
      sort: "name",
      page: 1,
    })
  })

  it("links each result to its detail page", () => {
    expect(
      resultHref(
        item({ category: "professionals", type: "physician", slug: "dr-a" })
      )
    ).toBe("/professionals/physician/dr-a")
    expect(
      resultHref(
        item({ category: "organizations", type: "hospital", slug: "city" })
      )
    ).toBe("/organizations/hospital/city")
    expect(resultHref(item({ category: "organizations", type: null }))).toBe(
      "/organizations"
    )
    expect(resultHref(item({ category: "packages", slug: "basic" }))).toBe(
      "/packages/basic"
    )
  })

  it("builds search addresses without defaults", () => {
    expect(
      searchHref({
        q: "heart",
        category: "professionals",
        sort: "-name",
        page: 2,
      })
    ).toBe("/search?q=heart&category=professionals&sort=-name&page=2")
    expect(searchHref({ q: "lab", sort: "name", page: 1 })).toBe(
      "/search?q=lab"
    )
    expect(searchHref({})).toBe("/search")
  })
})
