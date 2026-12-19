import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ConnectedApps } from "@/features/connected-apps"

export const metadata: Metadata = { title: "Connected apps" }

export default function ConnectedAppsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Connected apps"
        description="The SwasthoLink apps your account can open."
      />
      <ConnectedApps />
    </Container>
  )
}
