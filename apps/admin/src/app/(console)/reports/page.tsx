import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ReportsView } from "@/features/analytics"

export const metadata: Metadata = { title: "Reports" }

export default function ReportsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Reports"}
        description={"Analytics report runs and the status of each one."}
      />
      <QueryProvider>
        <ReportsView />
      </QueryProvider>
    </Container>
  )
}
