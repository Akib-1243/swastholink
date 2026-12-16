import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Notifications" }

export default function NotificationsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Notifications"
        description="Workspace Entry — Notifications."
      />
      {/* Future implementation (SL-PG-PROVIDER-004): <NotificationsContent /> */}
    </Container>
  )
}
