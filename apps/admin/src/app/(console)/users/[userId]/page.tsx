import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { AccountActivityList } from "@/features/security"
import { UserDetails } from "@/features/users"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "User details" }

export default async function UserDetailPage({
  params,
}: {
  params: Promise<{ userId: string }>
}) {
  const { userId } = await params
  const session = await requireAdminAccess(routes.users.detail(userId))
  if (!canPlatform(session, "account.manage")) notFound()
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="User details"
        description="Viewing an account's security activity is recorded."
      />
      <UserDetails
        key={`${session.identity.userId}:${userId}`}
        userId={userId}
        actorId={session.identity.userId}
        canManageRoles={canPlatform(session, "role.manage")}
      >
        {canPlatform(session, "audit.read.scoped") ? (
          <AccountActivityList accountId={userId} />
        ) : null}
      </UserDetails>
    </Container>
  )
}
