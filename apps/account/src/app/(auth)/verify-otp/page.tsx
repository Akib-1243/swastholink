import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NotYetAvailable } from "@/components/shared"
import { routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Enter your code" }

export default function VerifyOtpPage() {
  return (
    <Container size="sm" padding="none" className="space-y-6">
      <PageHeader
        title="Enter your code"
        description="Type the one-time code we sent you."
      />
      <NotYetAvailable
        icon="key"
        title="One-time codes are not sent yet"
        description="SwasthoLink does not send sign-in codes by text or email yet. Sign in with your password, or verify your email with the link we send."
        alternatives={[
          {
            label: "Sign in",
            description: "Use your email and password.",
            href: routes.auth.login,
            icon: "key",
          },
          {
            label: "Verify your email",
            description: "We send a link, not a code.",
            href: routes.auth.verifyEmail,
            icon: "mail",
          },
        ]}
      />
    </Container>
  )
}
