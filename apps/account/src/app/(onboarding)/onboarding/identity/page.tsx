import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Identity" }

export default function OnboardingIdentityPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Identity" description="Onboarding — Identity." />
      {/* Future implementation (SL-PG-ACCOUNT-013): <OnboardingIdentityContent /> */}
    </Container>
  )
}
