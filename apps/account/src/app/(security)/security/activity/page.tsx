import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Activity" }

export default function SecurityActivityPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Activity" description="Security — Activity." />
      {/* Future implementation (SL-PG-ACCOUNT-027): <SecurityActivityContent /> */}
    </Container>
  )
}
