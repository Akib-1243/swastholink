import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"
import { OrganizationPage as OrganizationDetails } from "@/features/workspace/organization"

export const metadata: Metadata = { title: "Organization" }

export default async function OrganizationPage({
  params,
}: {
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Organization"
        description="The organization, its locations and its members."
      />
      <SectionLinks
        label="Organization"
        links={[
          {
            label: "Organization profile",
            description: "Identity, contact details and address",
            icon: "building",
            href: routes.workspaceScoped.workspace.profile(workspaceId),
          },
          {
            label: "Locations",
            description: "Branches and facilities",
            icon: "map-pin",
            href: routes.workspaceScoped.workspace.locations(workspaceId),
          },
          {
            label: "Members",
            description: "Staff and their roles",
            icon: "users",
            href: routes.workspaceScoped.workspace.members(workspaceId),
          },
        ]}
      />
      <OrganizationDetails view="overview" />
    </>
  )
}
