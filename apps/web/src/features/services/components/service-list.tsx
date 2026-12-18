import { routes } from "@/config/routes"
import { DirectoryShell, type SearchParams } from "@/features/public-directory"
import { getServices } from "../api/get-services"
import { ServiceCard } from "./service-card"

export function ServiceList({ searchParams }: { readonly searchParams: SearchParams }) {
  return (
    <DirectoryShell
      searchParams={searchParams}
      href={routes.discovery.services}
      label="services"
      load={(query) => getServices({ q: query.q, sort: query.sort, page: query.page, perPage: 12 })}
      itemKey={(item) => item.id}
      renderItem={(item, view) => <ServiceCard service={item} view={view} />}
    />
  )
}
