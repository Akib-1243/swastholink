import type { PublicPackage } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard, formatMoney } from "@/features/public-directory"
import { audienceLabel, countItems, formatPrice } from "../utils/package-price"

export function PackageCard({
  healthPackage,
  view = "grid",
}: {
  readonly healthPackage: PublicPackage
  readonly view?: "grid" | "list"
}) {
  const was = formatMoney(healthPackage.compareAt)
  const audience = audienceLabel(healthPackage)
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.package(healthPackage.slug)}
      title={healthPackage.name}
      icon="package"
      label={countItems(healthPackage.items)}
      meta={[
        audience ? `For ${audience.toLowerCase()}` : null,
        healthPackage.provider.name
          ? `By ${healthPackage.provider.name}`
          : null,
      ]
        .filter(Boolean)
        .join(" · ")}
      description={healthPackage.summary}
      tags={[
        ...(healthPackage.homeCollection ? ["Home sample"] : []),
        ...healthPackage.items.map((item) => item.name),
      ]}
      footer={
        <p className="flex flex-wrap items-baseline gap-2">
          <span className="text-base font-semibold text-foreground">
            {formatPrice(healthPackage.price)}
          </span>
          {was ? <s className="text-sm text-muted-foreground">{was}</s> : null}
        </p>
      }
    />
  )
}
