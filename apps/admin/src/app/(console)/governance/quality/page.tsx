import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernanceQualityView } from "@/features/governance"

export const metadata: Metadata = { title: "Quality" }

export default function GovernanceQualityPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Quality"}
        description={"Quality records and their review."}
      />
      <QueryProvider>
        <GovernanceQualityView />
      </QueryProvider>
    </Container>
  )
}
