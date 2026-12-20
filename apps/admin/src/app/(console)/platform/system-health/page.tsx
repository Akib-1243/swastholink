import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SystemHealthView } from "@/features/platform-management"

export const metadata: Metadata = { title: "System Health" }

export default function PlatformSystemHealthPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"System Health"}
        description={"Live probes of the API health and readiness endpoints."}
      />
      <QueryProvider>
        <SystemHealthView />
      </QueryProvider>
    </Container>
  )
}
