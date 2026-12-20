import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { ListingModerationView } from "@/features/providers"
import { requireAdminAccess } from "@/lib/auth/require-auth"
import { QueryProvider } from "@/providers/query-provider"

export const metadata: Metadata = { title: "Listing review" }

export default async function ProvidersListingsPage() {
  const session = await requireAdminAccess(routes.providers.listings)
  if (!canPlatform(session, "verification.review")) notFound()
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Listing review"
        description="Take a single lab test, service or package off the public site, or put it back. Providers cannot lift a suspension themselves."
      />
      <QueryProvider>
        <ListingModerationView />
      </QueryProvider>
    </Container>
  )
}
