import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NotYetAvailable } from "@/components/shared"
import { routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Verify your phone" }

export default function VerifyPhonePage() {
  return (
    <Container size="sm" padding="none" className="space-y-6">
      <PageHeader
        title="Verify your phone"
        description="Confirm the phone number on your account."
      />
      <NotYetAvailable
        icon="phone"
        title="Phone verification is not available yet"
        description="We cannot confirm phone numbers by text yet. Your email is how we reach you and recover your account for now."
        alternatives={[
          {
            label: "Verify your email",
            description: "Confirm the address we use to reach you.",
            href: routes.auth.verifyEmail,
            icon: "mail",
          },
          {
            label: "Your profile",
            description: "See the details on your account.",
            href: routes.account.profile,
            icon: "user",
          },
        ]}
      />
    </Container>
  )
}
