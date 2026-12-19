import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NotYetAvailable } from "@/components/shared"
import { routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Account recovery" }

export default function SecurityRecoveryPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Account recovery" description="How you get back in if you forget your password." />
      <NotYetAvailable
        icon="refresh"
        title="Recovery is by email for now"
        description="If you forget your password, we email a reset link to your verified address. Recovery codes and a recovery phone are not offered yet."
        alternatives={[
          {
            label: "Reset your password by email",
            description: "Send a reset link to your verified email.",
            href: routes.auth.forgotPassword,
            icon: "mail",
          },
          {
            label: "Verify your email",
            description: "Recovery only works with a verified email.",
            href: routes.auth.verifyEmail,
            icon: "shield-check",
          },
          {
            label: "Update your email",
            description: "Keep the address you can still open.",
            href: routes.account.profile,
            icon: "user",
          },
        ]}
      />
    </Container>
  )
}
