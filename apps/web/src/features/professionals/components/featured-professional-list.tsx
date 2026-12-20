import type { DiscoverySort } from "@swastholink/contracts"
import { routes } from "@/config/routes"
import { FeaturedDirectoryList } from "@/features/public-directory"
import { getProfessionals } from "../api/get-professionals"
import { ProfessionalCard } from "./professional-card"

export function FeaturedProfessionalList({
  title = "Professionals",
  description = "Doctors, nurses, pharmacists and other professionals listed on SwasthoLink.",
  sort = "name",
}: {
  readonly title?: string
  readonly description?: string
  /** "soonest" puts the earliest free appointment first. */
  readonly sort?: DiscoverySort
} = {}) {
  return (
    <FeaturedDirectoryList
      title={title}
      description={description}
      href={sort === "soonest" ? `${routes.discovery.professionals}?sort=soonest` : routes.discovery.professionals}
      linkLabel="All professionals"
      load={async () => (await getProfessionals({ perPage: 6, sort })).data}
      itemKey={(item) => item.id}
      renderItem={(item) => <ProfessionalCard professional={item} />}
    />
  )
}
