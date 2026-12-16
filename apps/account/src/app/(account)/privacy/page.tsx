import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Privacy" }

export default function PrivacyPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Privacy" description="Identity — Privacy." />
      {/* Future implementation (SL-PG-ACCOUNT-022): <PrivacyContent /> */}
    </Container>
  )
}
