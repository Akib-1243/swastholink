import type { HealthcareOrganizationType } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { notFound } from "next/navigation"
import { itemMetadata } from "@/lib/seo/metadata"
import { JsonLd } from "@/components/seo/json-ld"
import { routes, slugRoute } from "@/config/routes"
import {
  DirectoryDetails,
  directoryHref,
  isOrganizationType,
  openingLines,
  organizationTypeHeading,
  organizationTypeLabel,
} from "@/features/public-directory"
import { organizationData } from "@/lib/seo/structured-data"
import { getOrganization } from "../api/get-organizations"

/**
 * An approved organization: emergency details first, then its places with
 * phone, opening hours and directions, and its departments. Professionals and
 * tests are found through search, since the directory has no per-organization
 * list yet.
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
  const PhoneIcon = icons.phone
  const ClockIcon = icons.clock
  const EmergencyIcon = icons.emergency

  return (
    <DirectoryDetails
      load={() => getOrganization(type, slug)}
      breadcrumb={[
        { label: "Organizations", href: routes.discovery.organizations },
        { label: organizationTypeHeading(type), href: listHref },
      ]}
      backHref={listHref}
      backLabel={`All ${organizationTypeHeading(type).toLowerCase()}`}
      render={(item) => {
        const emergencyPhone = item.facilities.find((site) => site.phone)?.phone
        return {
          title: item.name,
          description:
            item.summary ??
            `${organizationTypeLabel(item.organizationType)} approved on SwasthoLink${
              item.facilities.length > 0
                ? `, with ${item.facilities.length === 1 ? "one place" : `${item.facilities.length} places`}`
                : ""
            }.`,
          eyebrow: (
            <span className="flex flex-wrap gap-1.5">
              <Badge variant="secondary">
                {organizationTypeLabel(item.organizationType)}
              </Badge>
              <Badge variant="outline">Approved provider</Badge>
              {item.openNow ? <Badge variant="outline">Open now</Badge> : null}
            </span>
          ),
          body: (
            <>
              <JsonLd
                data={organizationData({
                  name: item.name,
                  path: slugRoute.organizationType(type, item.slug),
                  addresses: item.facilities,
                })}
              />
              {item.emergency ? (
                <div className="flex gap-4 rounded-3xl border border-destructive/30 bg-destructive/5 p-5">
                  <EmergencyIcon
                    className="size-6 shrink-0 text-destructive"
                    aria-hidden="true"
                  />
                  <div className="space-y-1">
                    <h2 className="text-base font-medium text-foreground">
                      Emergency department
                    </h2>
                    <p className="text-sm text-muted-foreground">
                      In a life-threatening emergency call 999 first.
                      {emergencyPhone ? (
                        <>
                          {" "}
                          To reach the hospital, call{" "}
                          <a
                            className="font-medium text-foreground underline-offset-4 hover:underline"
                            href={`tel:${emergencyPhone}`}
                          >
                            {emergencyPhone}
                          </a>
                          .
                        </>
                      ) : null}
                    </p>
                  </div>
                </div>
              ) : null}
              <section
                aria-labelledby="organization-places"
                className="space-y-4"
              >
                <h2
                  id="organization-places"
                  className="text-xl font-medium text-foreground"
                >
                  {item.facilities.length === 1
                    ? "Address and hours"
                    : "Places and hours"}
                </h2>
                {item.facilities.length === 0 ? (
                  <p className="text-sm text-muted-foreground">
                    No places are listed yet.
                  </p>
                ) : (
                  <ul className="grid gap-4 md:grid-cols-2">
                    {item.facilities.map((site, index) => {
                      const hours = openingLines(site.openingHours)
                      return (
                        <li
                          key={`${site.name}-${index}`}
                          className="space-y-4 rounded-3xl bg-card p-5 shadow-sm shadow-foreground/5"
                        >
                          <div className="flex flex-wrap items-start justify-between gap-2">
                            <p className="font-medium text-foreground">
                              {site.name}
                            </p>
                            {site.open24Hours ? (
                              <Badge variant="secondary">Open 24 hours</Badge>
                            ) : site.openNow ? (
                              <Badge variant="secondary">Open now</Badge>
                            ) : hours.length > 0 ? (
                              <Badge variant="outline">Closed now</Badge>
                            ) : null}
                          </div>
                          <p className="flex gap-2 text-sm text-muted-foreground">
                            <PinIcon
                              className="mt-0.5 size-4 shrink-0"
                              aria-hidden="true"
                            />
                            {[site.address, site.city, site.district]
                              .filter(Boolean)
                              .join(", ") || "Address not available"}
                          </p>
                          {site.phone ? (
                            <p className="flex gap-2 text-sm">
                              <PhoneIcon
                                className="mt-0.5 size-4 shrink-0 text-muted-foreground"
                                aria-hidden="true"
                              />
                              <a
                                className="font-medium text-foreground underline-offset-4 hover:underline"
                                href={`tel:${site.phone}`}
                              >
                                {site.phone}
                              </a>
                            </p>
                          ) : null}
                          {!site.open24Hours && hours.length > 0 ? (
                            <div className="flex gap-2 text-sm text-muted-foreground">
                              <ClockIcon
                                className="mt-0.5 size-4 shrink-0"
                                aria-hidden="true"
                              />
                              <dl className="space-y-0.5">
                                {hours.map((line) => (
                                  <div
                                    key={line.time}
                                    className="flex flex-wrap gap-x-2"
                                  >
                                    <dt>{line.days}</dt>
                                    <dd className="font-medium text-foreground">
                                      {line.time}
                                    </dd>
                                  </div>
                                ))}
                              </dl>
                            </div>
                          ) : null}
                          {site.latitude !== null && site.longitude !== null ? (
                            <a
                              className="inline-flex text-sm font-medium text-primary underline-offset-4 hover:underline"
                              href={`https://www.google.com/maps/dir/?api=1&destination=${site.latitude},${site.longitude}`}
                              target="_blank"
                              rel="noopener noreferrer"
                            >
                              Get directions
                              <span className="sr-only">
                                {" "}
                                (opens a map in a new tab)
                              </span>
                            </a>
                          ) : null}
                        </li>
                      )
                    })}
                  </ul>
                )}
              </section>
              {item.departments.length > 0 ? (
                <section
                  aria-labelledby="organization-departments"
                  className="space-y-4"
                >
                  <h2
                    id="organization-departments"
                    className="text-xl font-medium text-foreground"
                  >
                    Departments
                  </h2>
                  <ul className="flex flex-wrap gap-2">
                    {item.departments.map((name) => (
                      <li key={name}>
                        <Badge variant="secondary" className="h-8 px-3 text-sm">
                          {name}
                        </Badge>
                      </li>
                    ))}
                  </ul>
                </section>
              ) : null}
              <section
                aria-labelledby="organization-find"
                className="flex flex-wrap gap-3"
              >
                <h2 id="organization-find" className="sr-only">
                  Find more
                </h2>
                <ButtonLink
                  variant="outline"
                  href={directoryHref(routes.discovery.search, {
                    q: item.name,
                  })}
                >
                  Doctors, tests and packages here
                </ButtonLink>
              </section>
            </>
          ),
        }
      }}
    />
  )
}

/** Title and description for the page, from the same read. */
export async function organizationMetadata(
  organizationType: string,
  slug: string
) {
  if (!isOrganizationType(organizationType)) return { title: "Not found" }
  return itemMetadata(
    () => getOrganization(organizationType, slug),
    slugRoute.organizationType(organizationType, slug),
    "A healthcare organization approved on SwasthoLink."
  )
}
