import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { FinanceCommissionsView } from "@/features/finance"

export const metadata: Metadata = { title: "Commissions" }

export default function FinanceCommissionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Commissions"}
        description={"Commissions earned and their settlement."}
      />
      <QueryProvider>
        <FinanceCommissionsView />
      </QueryProvider>
    </Container>
  )
}
