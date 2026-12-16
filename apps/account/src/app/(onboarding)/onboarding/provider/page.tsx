import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Provider" }

export default function OnboardingProviderPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Provider" description="Onboarding — Provider." />
      {/* Future implementation (SL-PG-ACCOUNT-017): <OnboardingProviderContent /> */}
    </Container>
  )
}
