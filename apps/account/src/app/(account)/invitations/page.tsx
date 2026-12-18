import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { InvitationList } from "@/features/invitations"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Invitations" }

export default async function InvitationsPage() {
  await requireAuth(routes.account.invitations)
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Invitations"
        description="Workspace invitations addressed to your account. Open the invitation link from your email to accept."
      />
      <InvitationList />
    </Container>
  )
}
