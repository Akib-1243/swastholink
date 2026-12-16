import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Privacy" }

export default function PrivacyPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Privacy" description="Manage privacy." />
      {/* Future implementation (SL-PG-ADMIN-069): <PrivacyContent /> */}
    </Container>
  )
}
