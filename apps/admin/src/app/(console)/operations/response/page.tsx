import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Response" }

export default function OperationsResponsePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Response" description="Operations — Response." />
      {/* Future implementation (SL-PG-ADMIN-053): <OperationsResponseContent /> */}
    </Container>
  )
}
