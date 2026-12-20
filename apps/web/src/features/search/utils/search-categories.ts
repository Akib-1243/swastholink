import type { DiscoveryCategory, DiscoveryItem } from "@swastholink/contracts"
import type { IconName } from "@swastholink/ui/icons"
import { routes, slugRoute } from "@/config/routes"

export const searchCategories = [
  {
    value: "professionals",
    label: "Professionals",
    singular: "Professional",
    icon: "stethoscope",
  },
  {
    value: "organizations",
    label: "Organizations",
    singular: "Organization",
    icon: "hospital",
  },
  {
    value: "specialties",
    label: "Specialties",
    singular: "Specialty",
    icon: "heart",
  },
  {
    value: "services",
    label: "Services",
    singular: "Service",
    icon: "clipboard-check",
  },
  { value: "tests", label: "Tests", singular: "Test", icon: "test-tube" },
  {
    value: "packages",
    label: "Packages",
    singular: "Package",
    icon: "package",
  },
] as const satisfies readonly {
  value: DiscoveryCategory
  label: string
  singular: string
  icon: IconName
}[]

/** The orders the discovery search accepts. */
export const SEARCH_SORTS = [
  { value: "name", label: "Name, A to Z" },
  { value: "-name", label: "Name, Z to A" },
] as const

export function categoryInfo(category: DiscoveryCategory) {
  return searchCategories.find((entry) => entry.value === category)!
}

/** The detail page of a result; the category list when its type is missing. */
export function resultHref(item: DiscoveryItem): string {
  switch (item.category) {
    case "professionals":
      return item.type
        ? slugRoute.profession(item.type, item.slug)
        : routes.discovery.professionals
    case "organizations":
      return item.type
        ? slugRoute.organizationType(item.type, item.slug)
        : routes.discovery.organizations
    case "specialties":
      return slugRoute.specialty(item.slug)
    case "services":
      return slugRoute.service(item.slug)
    case "tests":
      return slugRoute.test(item.slug)
    case "packages":
      return slugRoute.package(item.slug)
  }
}

/** The directory page of one category, for browsing when a search finds nothing. */
export function categoryBrowseHref(category: DiscoveryCategory): string {
  return routes.discovery[category]
}

/**
 * The `/search` address for a query. Defaults (sort name, page 1, empty text)
 * are left out so the address stays short and shareable.
 */
export function searchHref(query: {
  readonly q?: string
  readonly category?: DiscoveryCategory
  readonly sort?: string
  readonly page?: number
}): string {
  const params = new URLSearchParams()
  if (query.q) params.set("q", query.q)
  if (query.category) params.set("category", query.category)
  if (query.sort && query.sort !== "name") params.set("sort", query.sort)
  if (query.page && query.page > 1) params.set("page", String(query.page))
  const text = params.toString()
  return text ? `${routes.discovery.search}?${text}` : routes.discovery.search
}
