import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ParticipationList } from "@/features/participation"
import { accountPath, routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Participation" }

export default function ParticipationPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Participation"
        description="Your additive healthcare contexts across SwasthoLink."
        actions={
          <ButtonLink
            href={accountPath(routes.onboarding.accountType)}
            size="sm"
          >
            Add context
          </ButtonLink>
        }
      />
      <ParticipationList />
    </Container>
  )
}
