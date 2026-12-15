import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"
import { OrganizationDirectory } from "@/features/organizations"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function OrganizationsPage() {
  const session = await requireAdminAccess(routes.organizations.index)
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="Organizations"
        description="Navigate organization governance."
      />
      <SectionLinks
        label="Organizations"
        links={[
          { label: "Pending", href: routes.organizations.pending },
          { label: "Verification", href: routes.organizations.verification },
          { label: "Verified", href: routes.organizations.verified },
        ]}
      />
      {canPlatform(session, "organization.lifecycle") ? (
        <OrganizationDirectory key={session.identity.userId} />
      ) : null}
    </Container>
  )
}
