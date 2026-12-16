import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Support" }

export default function SupportPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Support" description="Manage support." />
      {/* Future implementation (SL-PG-PORTAL-093): <SupportContent /> */}
    </Container>
  )
}
