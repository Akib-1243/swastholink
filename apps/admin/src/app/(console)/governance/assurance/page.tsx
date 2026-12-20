import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernanceAssuranceView } from "@/features/governance"

export const metadata: Metadata = { title: "Assurance" }

export default function GovernanceAssurancePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Assurance"}
        description={"Assurance cases and their progress."}
      />
      <QueryProvider>
        <GovernanceAssuranceView />
      </QueryProvider>
    </Container>
  )
}
