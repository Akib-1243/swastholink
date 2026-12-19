import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ProviderTypeSelection } from "@/features/onboarding"

export const metadata: Metadata = { title: "Join as a provider" }

export default function OnboardingProviderPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Join as a provider"
        description="Give care on SwasthoLink as a healthcare professional, or set up your hospital, clinic or lab."
      />
      <ProviderTypeSelection />
    </Container>
  )
}
