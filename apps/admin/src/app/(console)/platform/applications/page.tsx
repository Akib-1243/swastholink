import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { PlatformApplicationsView } from "@/features/platform-management"

export const metadata: Metadata = { title: "Applications" }

export default function PlatformApplicationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Applications"}
        description={"Workspaces using the platform."}
      />
      <QueryProvider>
        <PlatformApplicationsView />
      </QueryProvider>
    </Container>
  )
}
