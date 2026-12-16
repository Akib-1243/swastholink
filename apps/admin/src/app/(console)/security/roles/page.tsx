import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { RoleManager } from "@/features/users"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Platform roles" }

export default async function RolesPage() {
  const session = await requireAdminAccess("/security/roles")
  if (!canPlatform(session, "role.manage")) notFound()
  return (
    <Container size="full" padding="none" className="space-y-6">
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
