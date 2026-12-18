import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { PatientProfile } from "@/features/patient-profile"
import { requireAuth } from "@/lib/auth/require-auth"
import { QueryProvider } from "@/providers/query-provider"

export const metadata: Metadata = { title: "Profile" }

export default async function SettingsProfilePage() {
  await requireAuth(routes.settings.profile)
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Profile"
        description="The personal details in your patient profile."
      />
      <QueryProvider>
        <Suspense
          fallback={
            <div role="status" aria-label="Loading">
              <Skeleton aria-hidden="true" className="h-56 w-full rounded-xl" />
            </div>
          }
        >
          <PatientProfile />
        </Suspense>
      </QueryProvider>
    </Container>
  )
}
