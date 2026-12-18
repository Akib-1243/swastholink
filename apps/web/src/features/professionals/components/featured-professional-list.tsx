import { routes } from "@/config/routes"
import { FeaturedDirectoryList } from "@/features/public-directory"
import { getProfessionals } from "../api/get-professionals"
import { ProfessionalCard } from "./professional-card"

export function FeaturedProfessionalList() {
  return (
    <FeaturedDirectoryList
      title="Professionals"
      description="Doctors, nurses, pharmacists and other professionals listed on SwasthoLink."
      href={routes.discovery.professionals}
      linkLabel="All professionals"
      load={async () => (await getProfessionals({ perPage: 6, sort: "name" })).data}
      itemKey={(item) => item.id}
      renderItem={(item) => <ProfessionalCard professional={item} />}
    />
  )
}
