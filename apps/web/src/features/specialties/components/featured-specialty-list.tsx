import { routes } from "@/config/routes"
import { FeaturedDirectoryList } from "@/features/public-directory"
import { getSpecialties } from "../api/get-specialties"
import { SpecialtyCard } from "./specialty-card"

export function FeaturedSpecialtyList({
  title = "Specialties",
  description = "Find care by medical specialty.",
}: {
  readonly title?: string
  readonly description?: string
} = {}) {
  return (
    <FeaturedDirectoryList
      title={title}
      description={description}
      href={routes.discovery.specialties}
      linkLabel="All specialities"
      columns={4}
      load={async () =>
        (await getSpecialties({ perPage: 8, sort: "name" })).data
      }
      itemKey={(item) => item.id}
      renderItem={(item) => <SpecialtyCard specialty={item} />}
    />
  )
}
