import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { routes } from "@/config/routes"
import { PermissionList } from "@/features/security"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function SecurityPermissionsPage() {
  const session = await requireAdminAccess(routes.security.permissions)
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="Permissions"
        description="Each permission and the roles that include it. Read only: changes are made from the server console."
      />
      <PermissionList key={session.identity.userId} />
    </Container>
  )
}
