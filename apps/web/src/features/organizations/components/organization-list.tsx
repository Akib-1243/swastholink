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
import { NearMeButton } from "./near-me-button"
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
  if (organizationType !== undefined && !isOrganizationType(organizationType))
    notFound()
  const fixed = organizationType as HealthcareOrganizationType | undefined
  const href = fixed
    ? slugRoute.organizationCategory(fixed)
    : routes.discovery.organizations

  return (
    <DirectoryShell
      searchParams={searchParams}
      href={href}
      label="organizations"
      fields={[
        {
          kind: "text",
          name: "district",
          label: "Area",
          placeholder: "For example, Dhaka",
        },
        {
          kind: "select",
          name: "emergency",
          label: "Emergency care",
          anyLabel: "Any",
          options: [{ value: "1", label: "Has emergency" }],
        },
        {
          kind: "select",
          name: "openNow",
          label: "Opening",
          anyLabel: "Any time",
          options: [{ value: "1", label: "Open now" }],
        },
      ]}
      sorts={[
        { value: "name", label: "Name, A to Z" },
        { value: "-name", label: "Name, Z to A" },
        { value: "nearest", label: "Nearest to me" },
      ]}
      fixed={{ organizationType: fixed }}
      intro={
        <>
          <NearMeButton />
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
        </>
      }
      load={(query) =>
        getOrganizations({
          q: query.q,
          page: query.page,
          perPage: PER_PAGE,
          organizationType: fixed,
          district: query.district,
          emergency: query.emergency === "1",
          openNow: query.openNow === "1",
          lat: query.lat ? Number(query.lat) : undefined,
          lng: query.lng ? Number(query.lng) : undefined,
          sort: query.sort === "nearest" && !query.lat ? "name" : query.sort,
        })
      }
      itemKey={(item) => item.id}
      renderItem={(item, view) => (
        <OrganizationCard organization={item} view={view} />
      )}
    />
  )
}
