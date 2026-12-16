import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { UserDirectory } from "@/features/users"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "User accounts" }

export default async function UsersPage() {
  const session = await requireAdminAccess("/users")
  if (!canPlatform(session, "account.manage")) notFound()
  return (
    <Container size="full" padding="none" className="space-y-6">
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
