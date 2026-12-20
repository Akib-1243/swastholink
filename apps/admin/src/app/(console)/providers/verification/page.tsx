import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { ProvidersVerificationView } from "@/features/providers"

export const metadata: Metadata = { title: "Verification" }

export default function ProvidersVerificationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Verification"}
        description={"Verification records for healthcare providers."}
      />
      <QueryProvider>
        <ProvidersVerificationView />
      </QueryProvider>
    </Container>
  )
}
