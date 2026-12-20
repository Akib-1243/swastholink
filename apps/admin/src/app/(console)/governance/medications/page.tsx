import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernanceMedicationsView } from "@/features/governance"

export const metadata: Metadata = { title: "Medications" }

export default function GovernanceMedicationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Medications"}
        description={"The medication catalogue published to providers."}
      />
      <QueryProvider>
        <GovernanceMedicationsView />
      </QueryProvider>
    </Container>
  )
}
