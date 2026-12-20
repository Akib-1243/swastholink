import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { SecurityComplianceView } from "@/features/security"

export const metadata: Metadata = { title: "Compliance" }

export default function SecurityCompliancePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Compliance"}
        description={"Compliance records reviewed by security."}
      />
      <QueryProvider>
        <SecurityComplianceView />
      </QueryProvider>
    </Container>
  )
}
