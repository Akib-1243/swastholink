import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernancePoliciesView } from "@/features/governance"

export const metadata: Metadata = { title: "Policies" }

export default function GovernancePoliciesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Policies"}
        description={"Policies in force, their approval and retirement."}
      />
      <QueryProvider>
        <GovernancePoliciesView />
      </QueryProvider>
    </Container>
  )
}
