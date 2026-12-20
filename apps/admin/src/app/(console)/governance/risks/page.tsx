import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernanceRisksView } from "@/features/governance"

export const metadata: Metadata = { title: "Risks" }

export default function GovernanceRisksPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Risks"}
        description={"Registered risks and their mitigation."}
      />
      <QueryProvider>
        <GovernanceRisksView />
      </QueryProvider>
    </Container>
  )
}
