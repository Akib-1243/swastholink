import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernanceClinicalSafetyView } from "@/features/governance"

export const metadata: Metadata = { title: "Clinical Safety" }

export default function ClinicalSafetyPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Clinical Safety"}
        description={"Clinical safety events and their review."}
      />
      <QueryProvider>
        <GovernanceClinicalSafetyView />
      </QueryProvider>
    </Container>
  )
}
