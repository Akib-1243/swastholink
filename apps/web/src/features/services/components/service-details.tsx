import { ButtonLink } from "@swastholink/ui/components/button"
import { routes, slugRoute } from "@/config/routes"
import { itemMetadata } from "@/lib/seo/metadata"
import {
  DirectoryDetails,
  directoryHref,
  formatMoney,
  OfferingList,
  placeLabel,
  providerHref,
  visitModeLabel,
} from "@/features/public-directory"
import { getService } from "../api/get-services"

/** A service: what it is, and the approved providers that offer it with price and duration. */
export function ServiceDetails({ slug }: { readonly slug: string }) {
  return (
    <DirectoryDetails
      load={() => getService(slug)}
      breadcrumb={[{ label: "Services", href: routes.discovery.services }]}
      backHref={routes.discovery.services}
      backLabel="All services"
      render={(item) => {
        const price = formatMoney(item.priceFrom)
        return {
          title: item.name,
          description:
            item.description ?? (price ? `Offered from ${price}.` : undefined),
          body: (
            <>
              <section
                aria-labelledby="service-providers"
                className="space-y-4"
              >
                <h2
                  id="service-providers"
                  className="text-xl font-medium text-foreground"
                >
                  Who offers it
                </h2>
                <OfferingList
                  empty="No approved provider offers this service yet."
                  rows={item.offerings.map((offering, index) => ({
                    key: `${offering.provider.slug ?? "provider"}-${index}`,
                    provider: offering.provider.name ?? "Approved provider",
                    providerHref: providerHref(offering.provider),
                    place:
                      [offering.place?.name, placeLabel(offering.place)]
                        .filter(Boolean)
                        .join(", ") || null,
                    price: formatMoney(offering.price),
                    notes: [
                      visitModeLabel(offering.delivery),
                      offering.durationMinutes
                        ? `About ${offering.durationMinutes} min`
                        : null,
                    ],
                    detail: offering.description ? (
                      <p className="pt-1 text-sm text-muted-foreground">
                        {offering.description}
                      </p>
                    ) : null,
                  }))}
                />
              </section>
              <ButtonLink
                variant="outline"
                href={directoryHref(routes.discovery.packages, {
                  q: item.name,
                })}
              >
                Packages that include {item.name}
              </ButtonLink>
            </>
          ),
        }
      }}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function serviceMetadata(slug: string) {
  return itemMetadata(
    () => getService(slug),
    slugRoute.service(slug),
    "A healthcare service listed on SwasthoLink."
  )
}
