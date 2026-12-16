import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ChangePasswordForm } from "@/features/authentication"

export const metadata: Metadata = { title: "Password" }

export default function SecurityPasswordPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Password"
        description="Changing your password automatically revokes all other active sessions."
      />
      <ChangePasswordForm />
    </Container>
  )
}
