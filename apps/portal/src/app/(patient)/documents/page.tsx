import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Documents" }

export default function DocumentsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Documents" description="Records — Documents." />
      {/* Future implementation (SL-PG-PORTAL-017): <DocumentsContent /> */}
    </Container>
  )
}
