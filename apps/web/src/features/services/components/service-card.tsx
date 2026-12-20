import type { PublicService } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import {
  DirectoryCard,
  formatMoney,
  visitModeLabel,
} from "@/features/public-directory"

export function ServiceCard({
  service,
  view = "grid",
}: {
  readonly service: PublicService
  readonly view?: "grid" | "list"
}) {
  const price = formatMoney(service.priceFrom)
  const durations = service.offerings
    .map((offering) => offering.durationMinutes)
    .filter((minutes): minutes is number => minutes !== null)
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.service(service.slug)}
      title={service.name}
      icon="clipboard-check"
      description={service.description}
      tags={service.deliveries
        .map(visitModeLabel)
        .filter((mode): mode is string => Boolean(mode))}
      footer={
        price || durations.length > 0 ? (
          <p className="flex flex-wrap items-baseline justify-between gap-2">
            <span>
              {durations.length > 0
                ? `About ${Math.min(...durations)} min`
                : null}
            </span>
            {price ? (
              <span className="text-base font-semibold text-foreground">
                <span className="text-xs font-normal text-muted-foreground">
                  from{" "}
                </span>
                {price}
              </span>
            ) : null}
          </p>
        ) : null
      }
    />
  )
}
