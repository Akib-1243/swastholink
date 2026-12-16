import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Operations" }

export default function OperationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Operations" description="Manage operations." />
      {/* Future implementation (SL-PG-ADMIN-047): <OperationsContent /> */}
    </Container>
  )
}
