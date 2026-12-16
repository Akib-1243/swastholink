import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Claims" }

export default function FinanceClaimsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Claims" description="Finance — Claims." />
      {/* Future implementation (SL-PG-PROVIDER-076): <FinanceClaimsContent /> */}
    </Container>
  )
}
