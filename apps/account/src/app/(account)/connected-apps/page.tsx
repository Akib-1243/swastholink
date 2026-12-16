import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Connected Apps" }

export default function ConnectedAppsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Connected Apps"
        description="Identity — Connected Apps."
      />
      {/* Future implementation (SL-PG-ACCOUNT-003): <ConnectedAppsContent /> */}
    </Container>
  )
}
