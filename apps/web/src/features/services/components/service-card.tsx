import type { PublicService } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard } from "@/features/public-directory"

export function ServiceCard({
  service,
  view = "grid",
}: {
  readonly service: PublicService
  readonly view?: "grid" | "list"
}) {
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.service(service.slug)}
      title={service.name}
      icon="clipboard-check"
      description={service.description}
    />
  )
}
