import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { ConnectionRequests } from "@/features/provider-connections"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Connection requests" }

export default async function ProvidersRequestsPage() {
  await requireAuth(routes.providers.requests)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Connection requests"
        description="Accept the providers you know. Declining is always safe."
      />
      <ConnectionRequests />
    </Container>
  )
}
