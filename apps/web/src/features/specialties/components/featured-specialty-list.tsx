import { routes } from "@/config/routes"
import { FeaturedDirectoryList } from "@/features/public-directory"
import { getSpecialties } from "../api/get-specialties"
import { SpecialtyCard } from "./specialty-card"

export function FeaturedSpecialtyList() {
  return (
    <FeaturedDirectoryList
      title="Specialties"
      description="Find care by medical specialty."
      href={routes.discovery.specialties}
      linkLabel="All specialties"
      columns={4}
      load={async () => (await getSpecialties({ perPage: 8, sort: "name" })).data}
      itemKey={(item) => item.id}
      renderItem={(item) => <SpecialtyCard specialty={item} />}
    />
  )
}
