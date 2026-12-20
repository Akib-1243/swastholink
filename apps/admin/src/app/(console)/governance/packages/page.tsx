import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueryProvider } from "@/providers/query-provider"
import { GovernancePackagesView } from "@/features/governance"

export const metadata: Metadata = { title: "Packages" }

export default function GovernancePackagesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title={"Packages"}
        description={"Care packages offered on the platform."}
      />
      <QueryProvider>
        <GovernancePackagesView />
      </QueryProvider>
    </Container>
  )
}
