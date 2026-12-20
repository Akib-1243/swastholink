import type { PublicOrganization } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { slugRoute } from "@/config/routes"
import {
  DirectoryCard,
  organizationTypeLabel,
  placeLabel,
} from "@/features/public-directory"

export function OrganizationCard({
  organization,
  view = "grid",
}: {
  readonly organization: PublicOrganization
  readonly view?: "grid" | "list"
}) {
  const nearest = [...organization.facilities].sort(
    (a, b) => (a.distanceKm ?? Infinity) - (b.distanceKm ?? Infinity)
  )[0]
  const sites = organization.facilities.length
  const always = organization.facilities.some((site) => site.open24Hours)
  const where = [
    placeLabel(nearest ?? null),
    sites > 1 ? `${sites} places` : null,
  ]
    .filter(Boolean)
    .join(" · ")
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.organizationType(
        organization.organizationType,
        organization.slug
      )}
      title={organization.name}
      icon={
        organization.organizationType === "pharmacy"
          ? "pill"
          : organization.organizationType === "diagnostic_center"
            ? "flask"
            : "hospital"
      }
      imageUrl={organization.logoUrl}
      label={organizationTypeLabel(organization.organizationType)}
      verified
      description={organization.summary}
      meta={
        <span className="flex flex-wrap items-center gap-1.5">
          {always ? (
            <Badge variant="secondary">Open 24 hours</Badge>
          ) : organization.openNow ? (
            <Badge variant="secondary">Open now</Badge>
          ) : (
            <span>Closed now</span>
          )}
          {organization.emergency ? (
            <Badge variant="destructive">Emergency</Badge>
          ) : null}
          {organization.distanceKm !== null ? (
            <span>{organization.distanceKm.toFixed(1)} km away</span>
          ) : null}
        </span>
      }
      tags={organization.departments}
      footer={where ? <p>{where}</p> : null}
    />
  )
}
