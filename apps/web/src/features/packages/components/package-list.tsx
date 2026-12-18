import { routes } from "@/config/routes"
import { DirectoryShell, type SearchParams } from "@/features/public-directory"
import { getPackages } from "../api/get-packages"
import { PackageCard } from "./package-card"

export function PackageList({ searchParams }: { readonly searchParams: SearchParams }) {
  return (
    <DirectoryShell
      searchParams={searchParams}
      href={routes.discovery.packages}
      label="packages"
      load={(query) => getPackages({ q: query.q, sort: query.sort, page: query.page, perPage: 12 })}
      itemKey={(item) => item.id}
      renderItem={(item, view) => <PackageCard healthPackage={item} view={view} />}
    />
  )
}
