import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { WebhookDeliveriesView } from "@/features/platform-management"

export const metadata: Metadata = { title: "Webhook Deliveries" }

export default function IntegrationsWebhookDeliveriesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Webhook Deliveries"}
        description={
          "Outbox events sent to webhook subscribers. A failed delivery can be retried."
        }
      />
      <QueryProvider>
        <WebhookDeliveriesView />
      </QueryProvider>
    </Container>
  )
}
