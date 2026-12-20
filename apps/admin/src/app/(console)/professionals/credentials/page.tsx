import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ProfessionalCredentialsView } from "@/features/professional-verification"

export const metadata: Metadata = { title: "Credentials" }

export default function ProfessionalsCredentialsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Credentials"}
        description={"Professional credentials and their verification."}
      />
      <QueryProvider>
        <ProfessionalCredentialsView />
      </QueryProvider>
    </Container>
  )
}
