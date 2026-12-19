import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { WelcomeSteps } from "@/features/onboarding"

export const metadata: Metadata = { title: "Welcome" }

export default function WelcomePage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <WelcomeSteps />
    </Container>
  )
}
