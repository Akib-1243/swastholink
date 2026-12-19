import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { SentInvitationList } from "@/features/family"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Invitations" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

export default async function FamilyInvitationsPage({ searchParams }: Props) {
  await requireAuth(routes.family.invitations)
  const page = pageFrom((await searchParams).page)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Invitations"
        description="Family members you invited who have not answered yet."
      />
      <SentInvitationList page={page} />
    </Container>
  )
}
