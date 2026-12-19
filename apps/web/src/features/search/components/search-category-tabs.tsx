import type { DiscoveryCategory } from "@swastholink/contracts"
import { DirectoryTypeFilters } from "@/features/public-directory"
import { searchCategories, searchHref } from "../utils/search-categories"

/** "All" plus the six categories; each keeps the search text and starts again at page 1. */
export function SearchCategoryTabs({
  q,
  sort,
  category,
}: {
  readonly q?: string
  readonly sort: string
  readonly category?: DiscoveryCategory
}) {
  const href = (value?: DiscoveryCategory) => searchHref({ q, category: value, sort })
  return (
    <DirectoryTypeFilters
      label="Result categories"
      active={category}
      items={[
        { value: "", label: "All", href: href() },
        ...searchCategories.map((entry) => ({
          value: entry.value,
          label: entry.label,
          href: href(entry.value),
        })),
      ]}
    />
  )
}
