import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Response" }

export default function ResponsePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Response" description="Manage response." />
      {/* Future implementation (SL-PG-PROVIDER-149): <ResponseContent /> */}
    </Container>
  )
}
