import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { notFound } from "next/navigation"
import { UserDirectory } from "@/features/users"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function UsersPage() {
  const session = await requireAdminAccess("/users")
  if (!canPlatform(session, "account.manage")) notFound()
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="User accounts"
        description="Suspending an account signs it out across all devices."
      />
      <UserDirectory
        key={session.identity.userId}
        actorId={session.identity.userId}
      />
    </Container>
  )
}
