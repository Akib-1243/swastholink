import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NotYetAvailable } from "@/components/shared"
import { routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Two-step sign-in" }

export default function MfaPage() {
  return (
    <Container size="sm" padding="none" className="space-y-6">
      <PageHeader title="Two-step sign-in" description="Enter the code from your second step." />
      <NotYetAvailable
        icon="shield"
        title="Two-step sign-in is not offered yet"
        description="Your account does not use a second sign-in step, so there is no code to enter. Sign in with your email and password."
        alternatives={[
          {
            label: "Sign in",
            description: "Use your email and password.",
            href: routes.auth.login,
            icon: "key",
          },
          {
            label: "Forgot your password?",
            description: "We email a reset link.",
            href: routes.auth.forgotPassword,
            icon: "mail",
          },
        ]}
      />
    </Container>
  )
}
