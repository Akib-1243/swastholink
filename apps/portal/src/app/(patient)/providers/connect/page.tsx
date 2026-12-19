import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { ConnectGuide } from "@/features/provider-connections"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Connect to a provider" }

export default async function ProvidersConnectPage() {
  await requireAuth(routes.providers.connect)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Connect to a provider"
        description="Link the doctors and hospitals you visit, in three steps."
      />
      <ConnectGuide />
    </Container>
  )
}
