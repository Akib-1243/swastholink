import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { AccessCapabilities } from "@/features/access"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Access" }

export default async function AccessPage() {
  await requireAuth(routes.account.access)
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Access"
        description="Review the platform and workspace permissions granted to your account. Laravel checks them on every request."
      />
      <AccessCapabilities />
    </Container>
  )
}
