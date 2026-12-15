import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { notFound } from "next/navigation"
import { RoleManager } from "@/features/users"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function RolesPage() {
  const session = await requireAdminAccess("/security/roles")
  if (!canPlatform(session, "role.manage")) notFound()
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="Platform roles"
        description="Grant or revoke a fixed platform role for a verified account."
      />
      <RoleManager
        key={session.identity.userId}
        actorId={session.identity.userId}
      />
    </Container>
  )
}
