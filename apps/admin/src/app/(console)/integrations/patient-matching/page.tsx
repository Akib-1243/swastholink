import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { IntegrationsPatientMatchingView } from "@/features/interoperability"

export const metadata: Metadata = { title: "Patient Matching" }

export default function IntegrationsPatientMatchingPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Patient Matching"}
        description={"Candidate patient matches awaiting review."}
      />
      <QueryProvider>
        <IntegrationsPatientMatchingView />
      </QueryProvider>
    </Container>
  )
}
