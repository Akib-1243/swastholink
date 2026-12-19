import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NotYetAvailable } from "@/components/shared"
import { routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Backup codes" }

export default function SecurityBackupCodesPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Backup codes" description="One-time codes for when you cannot use your phone." />
      <NotYetAvailable
        icon="key"
        title="Backup codes are not offered yet"
        description="Backup codes come with two-step sign-in, which is not offered yet. If you lose access, reset your password from your verified email."
        alternatives={[
          {
            label: "Reset by email",
            description: "We send a reset link to your verified email.",
            href: routes.auth.forgotPassword,
            icon: "mail",
          },
          {
            label: "Verify your email",
            description: "Make sure the reset link can reach you.",
            href: routes.auth.verifyEmail,
            icon: "shield-check",
          },
        ]}
      />
    </Container>
  )
}
