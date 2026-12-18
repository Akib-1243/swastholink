import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { navigation, type NavigationItem } from "@/config/navigation"
import { routes } from "@/config/routes"
import { OrganizationDirectory } from "@/features/organizations"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Organizations" }

export default async function OrganizationsPage() {
  const session = await requireAdminAccess(routes.organizations.index)
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Organizations"
        description="Navigate organization governance."
      />
      <NavList
        label="Organizations"
        links={(navigation.organizations as readonly NavigationItem[])
          .slice(1)
          .map((item) => ({
            label: item.title,
            href: item.href,
            icon: item.icon,
          }))}
      />
      {canPlatform(session, "organization.lifecycle") ? (
        <OrganizationDirectory key={session.identity.userId} />
      ) : null}
    </Container>
  )
}
