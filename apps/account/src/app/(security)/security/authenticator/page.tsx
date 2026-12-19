import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NotYetAvailable } from "@/components/shared"
import { routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Authenticator app" }

export default function SecurityAuthenticatorPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Authenticator app" description="Use an app on your phone to make sign-in codes." />
      <NotYetAvailable
        icon="smartphone"
        title="Authenticator apps are not supported yet"
        description="You cannot link an authenticator app yet. It will arrive with two-step sign-in."
        alternatives={[
          {
            label: "Change your password",
            description: "Use a long password you use nowhere else.",
            href: routes.security.password,
            icon: "lock",
          },
          {
            label: "Check signed-in devices",
            description: "Sign out anything you do not recognise.",
            href: routes.security.sessions,
            icon: "monitor-smartphone",
          },
        ]}
      />
    </Container>
  )
}
