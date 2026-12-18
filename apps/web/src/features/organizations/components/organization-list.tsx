import type { HealthcareOrganizationType } from "@swastholink/contracts"
import { notFound } from "next/navigation"
import { routes, slugRoute } from "@/config/routes"
import {
  DirectoryShell,
  DirectoryTypeFilters,
  isOrganizationType,
  organizationTypeOptions,
  type SearchParams,
} from "@/features/public-directory"
import { getOrganizations } from "../api/get-organizations"
import { OrganizationCard } from "./organization-card"

const PER_PAGE = 12

/** `/organizations` and `/organizations/[organizationType]`. An unknown type is not found. */
export function OrganizationList({
  searchParams,
  organizationType,
}: {
  readonly searchParams: SearchParams
  readonly organizationType?: string
}) {
  if (organizationType !== undefined && !isOrganizationType(organizationType)) notFound()
  const fixed = organizationType as HealthcareOrganizationType | undefined
  const href = fixed ? slugRoute.organizationCategory(fixed) : routes.discovery.organizations

  return (
    <DirectoryShell
      searchParams={searchParams}
      href={href}
      label="organizations"
      fields={[{ kind: "text", name: "district", label: "District", placeholder: "For example, Dhaka" }]}
      fixed={{ organizationType: fixed }}
      intro={
        <DirectoryTypeFilters
          label="Organization types"
          active={fixed}
          items={[
            { value: "", label: "All", href: routes.discovery.organizations },
            ...organizationTypeOptions.map((option) => ({
              value: option.value,
              label: option.label,
              href: slugRoute.organizationCategory(option.value),
            })),
          ]}
        />
      }
      load={(query) =>
        getOrganizations({
          q: query.q,
          sort: query.sort,
          page: query.page,
          perPage: PER_PAGE,
          organizationType: fixed,
          district: query.district,
        })
      }
      itemKey={(item) => item.id}
      renderItem={(item, view) => <OrganizationCard organization={item} view={view} />}
    />
  )
}
