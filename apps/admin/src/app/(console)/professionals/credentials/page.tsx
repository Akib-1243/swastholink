import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Credentials" }

export default function ProfessionalsCredentialsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Credentials"
        description="Professionals — Credentials."
      />
      {/* Future implementation (SL-PG-ADMIN-072): <ProfessionalsCredentialsContent /> */}
    </Container>
  )
}
