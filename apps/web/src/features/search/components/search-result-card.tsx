import type { DiscoveryItem } from "@swastholink/contracts"
import { DirectoryCard } from "@/features/public-directory"
import { categoryInfo, resultHref } from "../utils/search-categories"

export function SearchResultCard({ item }: { readonly item: DiscoveryItem }) {
  const info = categoryInfo(item.category)
  return (
    <DirectoryCard
      href={resultHref(item)}
      title={item.title}
      icon={info.icon}
      label={info.singular}
      description={item.description}
      tags={item.type ? [item.type.replaceAll("_", " ")] : []}
    />
  )
}
