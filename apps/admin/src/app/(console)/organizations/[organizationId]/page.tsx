import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { OrganizationDetails } from "@/features/organizations"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function OrganizationDetailPage({
  params,
}: {
  params: Promise<{ organizationId: string }>
}) {
  const { organizationId } = await params
  const session = await requireAdminAccess(
    routes.organizations.detail(organizationId)
  )
  if (!canPlatform(session, "organization.lifecycle")) notFound()
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="Organization details"
        description="Standing and workspaces only. Members and patient data are not shown."
      />
      <OrganizationDetails
        key={`${session.identity.userId}:${organizationId}`}
        organizationId={organizationId}
      />
    </Container>
  )
}
