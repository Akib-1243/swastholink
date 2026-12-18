import type { PublicOrganization } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard, organizationTypeLabel } from "@/features/public-directory"

export function OrganizationCard({
  organization,
  view = "grid",
}: {
  readonly organization: PublicOrganization
  readonly view?: "grid" | "list"
}) {
  const place = organization.facilities.find((site) => site.city || site.district)
  const sites = organization.facilities.length
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.organizationType(organization.organizationType, organization.slug)}
      title={organization.name}
      icon={organization.organizationType === "pharmacy" ? "pill" : organization.organizationType === "diagnostic_center" ? "flask" : "hospital"}
      label={organizationTypeLabel(organization.organizationType)}
      footer={
        place || sites > 1 ? (
          <p>
            {[place?.city ?? place?.district, sites > 1 ? `${sites} facilities` : null].filter(Boolean).join(" · ")}
          </p>
        ) : null
      }
    />
  )
}
