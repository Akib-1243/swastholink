import { routes } from "@/config/routes"
import { DirectoryShell, type SearchParams } from "@/features/public-directory"
import { getSpecialties } from "../api/get-specialties"
import { SpecialtyCard } from "./specialty-card"

export function SpecialtyList({
  searchParams,
}: {
  readonly searchParams: SearchParams
}) {
  return (
    <DirectoryShell
      searchParams={searchParams}
      href={routes.discovery.specialties}
      label="specialties"
      load={(query) =>
        getSpecialties({
          q: query.q,
          sort: query.sort,
          page: query.page,
          perPage: 24,
        })
      }
      itemKey={(item) => item.id}
      renderItem={(item, view) => (
        <SpecialtyCard specialty={item} view={view} />
      )}
    />
  )
}
