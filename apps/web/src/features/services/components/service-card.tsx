import type { PublicService } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard } from "@/features/public-directory"

export function ServiceCard({ service }: { readonly service: PublicService }) {
  return (
    <DirectoryCard
      href={slugRoute.service(service.slug)}
      title={service.name}
      icon="clipboard-check"
      description={service.description}
    />
  )
}
