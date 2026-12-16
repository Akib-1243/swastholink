import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Care" }

export default function OperationsCarePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Care" description="Operations — Care." />
      {/* Future implementation (SL-PG-ADMIN-049): <OperationsCareContent /> */}
    </Container>
  )
}
