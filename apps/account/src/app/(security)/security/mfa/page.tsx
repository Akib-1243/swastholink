import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NotYetAvailable } from "@/components/shared"
import { routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Two-step sign-in" }

export default function SecurityMfaPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Two-step sign-in" description="Add a second step, such as a code from your phone, when you sign in." />
      <NotYetAvailable
        icon="shield"
        title="Two-step sign-in is not offered yet"
        description="SwasthoLink does not ask for a second sign-in step yet. Until it does, a strong password and watching your signed-in devices keep your account safe."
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
          {
            label: "Review recent activity",
            description: "See sign-ins and changes to your account.",
            href: routes.security.activity,
            icon: "history",
          },
          {
            label: "Verify your email",
            description: "Recovery links go to a verified email only.",
            href: routes.auth.verifyEmail,
            icon: "mail",
          },
        ]}
      />
    </Container>
  )
}
