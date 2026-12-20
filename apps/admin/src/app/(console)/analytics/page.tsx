import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { AnalyticsView } from "@/features/analytics"

export const metadata: Metadata = { title: "Analytics" }

export default function AnalyticsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Analytics"}
        description={"Business analytics snapshots across the platform."}
      />
      <QueryProvider>
        <AnalyticsView />
      </QueryProvider>
    </Container>
  )
}
