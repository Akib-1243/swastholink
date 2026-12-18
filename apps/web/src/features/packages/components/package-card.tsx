import type { PublicPackage } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard } from "@/features/public-directory"
import { countItems, formatPrice } from "../utils/package-price"

export function PackageCard({
  healthPackage,
  view = "grid",
}: {
  readonly healthPackage: PublicPackage
  readonly view?: "grid" | "list"
}) {
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.package(healthPackage.slug)}
      title={healthPackage.name}
      icon="package"
      label={countItems(healthPackage.items)}
      description={healthPackage.provider.name ? `By ${healthPackage.provider.name}` : null}
      footer={<p className="text-base font-medium text-foreground">{formatPrice(healthPackage.price)}</p>}
    />
  )
}
