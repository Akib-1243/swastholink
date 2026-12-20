import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { PlatformMaintenanceView } from "@/features/platform-management"

export const metadata: Metadata = { title: "Maintenance" }

export default function PlatformMaintenancePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Maintenance"}
        description={"Maintenance windows recorded for the platform."}
      />
      <QueryProvider>
        <PlatformMaintenanceView />
      </QueryProvider>
    </Container>
  )
}
