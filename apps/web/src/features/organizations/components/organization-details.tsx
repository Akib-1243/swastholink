import type { HealthcareOrganizationType } from "@swastholink/contracts"
import { Card, CardContent, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { notFound } from "next/navigation"
import { itemMetadata } from "@/lib/seo/metadata"
import { JsonLd } from "@/components/seo/json-ld"
import { routes, slugRoute } from "@/config/routes"
import {
  DirectoryDetails,
  isOrganizationType,
  organizationTypeHeading,
  organizationTypeLabel,
} from "@/features/public-directory"
import { organizationData } from "@/lib/seo/structured-data"
import { getOrganization } from "../api/get-organizations"

/**
 * Today the API sends the name, type and facilities. Logo, description,
 * contact details, verified status and offered services follow once Laravel
 * publishes them.
 */
export function OrganizationDetails({
  organizationType,
  slug,
}: {
  readonly organizationType: string
  readonly slug: string
}) {
  if (!isOrganizationType(organizationType)) notFound()
  const type: HealthcareOrganizationType = organizationType
  const listHref = slugRoute.organizationCategory(type)
  const PinIcon = icons["map-pin"]

  return (
    <DirectoryDetails
      load={() => getOrganization(type, slug)}
      breadcrumb={[
        { label: "Organizations", href: routes.discovery.organizations },
        { label: organizationTypeHeading(type), href: listHref },
      ]}
      backHref={listHref}
      backLabel={`All ${organizationTypeHeading(type).toLowerCase()}`}
      render={(item) => ({
        title: item.name,
        description: `${organizationTypeLabel(item.organizationType)} approved on SwasthoLink${
          item.facilities.length > 0 ? `, with ${item.facilities.length === 1 ? "one facility" : `${item.facilities.length} facilities`}` : ""
        }.`,
        body: (
          <>
            <JsonLd
              data={organizationData({
                name: item.name,
                path: slugRoute.organizationType(type, item.slug),
                addresses: item.facilities,
              })}
            />
            <Card>
              <CardHeader>
                <CardTitle>
                  <h2 className="text-base font-medium">Facilities</h2>
                </CardTitle>
              </CardHeader>
              <CardContent>
                {item.facilities.length === 0 ? (
                  <p className="text-sm text-muted-foreground">No facilities are listed yet.</p>
                ) : (
                  <ul className="divide-y divide-border">
                    {item.facilities.map((site, index) => (
                      <li key={`${site.name}-${index}`} className="flex gap-3 py-3 first:pt-0 last:pb-0">
                        <PinIcon className="mt-0.5 size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                        <div className="min-w-0">
                          <p className="font-medium text-foreground">{site.name}</p>
                          <p className="text-sm text-muted-foreground">
                            {[site.address, site.city, site.district].filter(Boolean).join(", ") || "Address not available"}
                          </p>
                        </div>
                      </li>
                    ))}
                  </ul>
                )}
              </CardContent>
            </Card>
          </>
        ),
      })}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function organizationMetadata(organizationType: string, slug: string) {
  if (!isOrganizationType(organizationType)) return { title: "Not found" }
  return itemMetadata(() => getOrganization(organizationType, slug), slugRoute.organizationType(organizationType, slug), "A healthcare organization approved on SwasthoLink.")
}
