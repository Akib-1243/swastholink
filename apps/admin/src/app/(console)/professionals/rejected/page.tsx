import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ProfessionalRejectedView } from "@/features/professional-verification"

export const metadata: Metadata = { title: "Rejected" }

export default function ProfessionalsRejectedPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Rejected"}
        description={"Professional verification requests that were rejected."}
      />
      <QueryProvider>
        <ProfessionalRejectedView />
      </QueryProvider>
    </Container>
  )
}
