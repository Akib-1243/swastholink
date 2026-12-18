import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CommunicationPreferences } from "@/features/preferences"
import { routes } from "@/config/routes"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Preferences" }

export default async function PreferencesPage() {
  await requireAuth(routes.account.preferences)
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Preferences"
        description="Choose how SwasthoLink reaches you for appointments, results, billing, care, security, and news."
      />
      <CommunicationPreferences />
    </Container>
  )
}
