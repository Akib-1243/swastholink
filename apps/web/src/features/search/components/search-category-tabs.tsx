import type { DiscoveryCategory } from "@swastholink/contracts"
import { DirectoryTypeFilters } from "@/features/public-directory"
import { searchCategories, searchHref } from "../utils/search-categories"

/** "All" plus the six categories; each keeps the search text and starts again at page 1. */
export function SearchCategoryTabs({
  q,
  sort,
  category,
  counts,
}: {
  readonly q?: string
  readonly sort: string
  readonly category?: DiscoveryCategory
  /** Matches per category, when known; shown after each label. */
  readonly counts?: Partial<Record<DiscoveryCategory, number>>
}) {
  const label = (text: string, value: DiscoveryCategory) => {
    const count = counts?.[value]
    return count === undefined
      ? text
      : `${text} (${count.toLocaleString("en-GB")})`
  }
  const href = (value?: DiscoveryCategory) =>
    searchHref({ q, category: value, sort })
  return (
    <DirectoryTypeFilters
      label="Result categories"
      active={category}
      items={[
        { value: "", label: "All", href: href() },
        ...searchCategories.map((entry) => ({
          value: entry.value,
          label: label(entry.label, entry.value),
          href: href(entry.value),
        })),
      ]}
    />
  )
}
