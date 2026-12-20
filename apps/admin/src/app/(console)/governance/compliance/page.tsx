import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernanceComplianceView } from "@/features/governance"

export const metadata: Metadata = { title: "Compliance" }

export default function GovernanceCompliancePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Compliance"}
        description={"Compliance records across the platform."}
      />
      <QueryProvider>
        <GovernanceComplianceView />
      </QueryProvider>
    </Container>
  )
}
